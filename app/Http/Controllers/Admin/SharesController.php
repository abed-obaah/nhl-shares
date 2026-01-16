<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Share;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class SharesController extends Controller
{
    /**
     * Display shares index page.
     */
  public function index(Request $request)
{
    $query = Share::with('user')->latest();
    
    // Search
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('share_id', 'like', "%{$search}%")
              ->orWhere('team_code', 'like', "%{$search}%")
              ->orWhere('team_name', 'like', "%{$search}%")
              ->orWhereHas('user', function($q) use ($search) {
                  $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
              });
        });
    }
    
    // Filter by team
    if ($request->filled('team')) {
        $query->where('team_code', $request->team);
    }
    
    // Filter by status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    $shares = $query->paginate($request->get('per_page', 10));
    
    // Get statistics
    $stats = [
        'total_shares' => Share::count(),
        'active_shares' => Share::active()->count(),
        'pending_shares' => Share::pending()->count(),
        'total_value' => Share::active()->sum('value'),
    ];
    
    // Get unique teams for filter
    $teams = Share::select('team_code', 'team_name')
        ->distinct()
        ->orderBy('team_name')
        ->get();
    
    // If it's an AJAX request, return JSON
    if ($request->ajax() || $request->wantsJson()) {
        return response()->json([
            'shares' => $shares,
            'stats' => $stats,
            'teams' => $teams,
        ]);
    }
    
    // Otherwise, return the view
    return view('admin.shares.index', compact('shares', 'stats', 'teams'));
}

    /**
     * Store a new share.
     */
    public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'team_code' => 'required|string|max:10',
        'user_email' => 'nullable|email|exists:users,email',
        'value' => 'required|numeric|min:0',
        'quantity' => 'required|integer|min:1|max:100',
        'notes' => 'nullable|string|max:500',
        'purchase_date' => 'nullable|date',
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors(),
            'message' => 'Please fix the errors below.'
        ], 422);
    }

    try {
        DB::beginTransaction();
        
        $userId = null;
        if ($request->filled('user_email')) {
            $user = User::where('email', $request->user_email)->first();
            $userId = $user->id ?? null;
        }

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('shares', 'public');
                $imagePaths[] = $path;
            }
        }

        // Get team name - this will come from frontend or we'll generate it
        $teamName = $request->team_name ?? $request->team_code . ' Team';

        $shares = [];
        for ($i = 0; $i < $request->quantity; $i++) {
            $share = Share::create([
                'share_id' => Share::generateShareId(),
                'team_code' => $request->team_code,
                'team_name' => $teamName,
                'user_id' => $userId,
                'value' => $request->value,
                'status' => 'active',
                'notes' => $request->notes,
                'purchase_date' => $request->purchase_date ?: now(),
                'images' => $imagePaths,
            ]);
            
            $shares[] = $share;
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => $request->quantity . ' share(s) created successfully!',
            'shares' => $shares,
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to create shares: ' . $e->getMessage(),
        ], 500);
    }
}

    /**
     * Update a share.
     */
  public function update(Request $request, $id)
{
    $share = Share::findOrFail($id);

    $validator = Validator::make($request->all(), [
        'team_code' => 'required|string|max:10',
        'user_email' => 'nullable|email|exists:users,email',
        'value' => 'required|numeric|min:0',
        'status' => 'required|in:active,pending,frozen',
        'notes' => 'nullable|string|max:500',
        'images' => 'nullable|array',
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'existing_images' => 'nullable|array',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors(),
            'message' => 'Please fix the errors below.'
        ], 422);
    }

    try {
        $userId = null;
        if ($request->filled('user_email')) {
            $user = User::where('email', $request->user_email)->first();
            $userId = $user->id ?? null;
        }

        // Handle images
        $currentImages = $share->images ?? [];
        $existingImages = $request->input('existing_images', []);
        
        // Remove deleted images from storage
        $deletedImages = array_diff($currentImages, $existingImages);
        foreach ($deletedImages as $imagePath) {
            Storage::disk('public')->delete($imagePath);
        }
        
        $imagePaths = $existingImages;
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('shares', 'public');
                $imagePaths[] = $path;
            }
        }

        // Get team name
        $teamName = $request->team_name ?? $request->team_code . ' Team';

        $share->update([
            'team_code' => $request->team_code,
            'team_name' => $teamName,
            'user_id' => $userId,
            'value' => $request->value,
            'status' => $request->status,
            'notes' => $request->notes,
            'images' => $imagePaths,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Share updated successfully!',
            'share' => $share->load('user'),
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update share: ' . $e->getMessage(),
        ], 500);
    }
}

    /**
     * Delete a share.
     */
    public function destroy($id)
    {
        try {
            $share = Share::findOrFail($id);
            $share->delete();

            return response()->json([
                'success' => true,
                'message' => 'Share deleted successfully!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete share: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Bulk actions for shares.
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:activate,freeze,delete,export',
            'share_ids' => 'required|array',
            'share_ids.*' => 'exists:shares,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid request data.',
                'errors' => $validator->errors(),
            ], 422);
        }

        try {
            $shares = Share::whereIn('id', $request->share_ids);
            $count = $shares->count();

            switch ($request->action) {
                case 'activate':
                    $shares->update(['status' => 'active']);
                    $message = "{$count} share(s) activated successfully!";
                    break;
                
                case 'freeze':
                    $shares->update(['status' => 'frozen']);
                    $message = "{$count} share(s) frozen successfully!";
                    break;
                
                case 'delete':
                    $shares->delete();
                    $message = "{$count} share(s) deleted successfully!";
                    break;
                
                case 'export':
                    return $this->exportShares($request->share_ids);
            }

            return response()->json([
                'success' => true,
                'message' => $message,
                'count' => $count,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to perform bulk action: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Export shares as CSV.
     */
    private function exportShares($shareIds)
    {
        $shares = Share::with('user')
            ->whereIn('id', $shareIds)
            ->get();

        $csv = "Share ID,Team,Team Name,Owner Email,Value,Status,Purchase Date,Notes\n";
        
        foreach ($shares as $share) {
            $csv .= sprintf(
                '%s,%s,%s,%s,%s,%s,%s,%s',
                $share->share_id,
                $share->team_code,
                $share->team_name,
                $share->user->email ?? 'N/A',
                $share->formatted_value,
                $share->status,
                $share->purchase_date?->format('Y-m-d') ?? 'N/A',
                '"' . str_replace('"', '""', $share->notes ?? '') . '"'
            ) . "\n";
        }

        $filename = 'shares_export_' . date('Y-m-d_H-i-s') . '.csv';

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    /**
     * Get share statistics.
     */
    public function getStats()
    {
        $stats = [
            'total_shares' => Share::count(),
            'active_shares' => Share::active()->count(),
            'pending_shares' => Share::pending()->count(),
            'frozen_shares' => Share::frozen()->count(),
            'total_value' => Share::active()->sum('value'),
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats,
        ]);
    }

    /**
     * Get share details.
     */
    public function show($id)
    {
        $share = Share::with('user')->findOrFail($id);

        return response()->json([
            'success' => true,
            'share' => $share,
        ]);
    }

    /**
     * Search users by email.
     */
    public function searchUsers(Request $request)
    {
        $users = User::where('email', 'like', "%{$request->q}%")
            ->orWhere('name', 'like', "%{$request->q}%")
            ->select('id', 'name', 'email')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    /**
     * Get teams for dropdown.
     */
    public function getTeams()
    {
        $teams = Share::select('team_code', 'team_name')
            ->distinct()
            ->orderBy('team_name')
            ->get();

        return response()->json([
            'success' => true,
            'teams' => $teams,
        ]);
    }

    /**
 * Export all shares.
 */
public function exportAll(Request $request)
{
    try {
        $shares = Share::with('user')->get();
        
        $csv = "Share ID,Team Code,Team Name,Owner Email,Value,Status,Purchase Date,Notes\n";
        
        foreach ($shares as $share) {
            $csv .= sprintf(
                '%s,%s,%s,%s,%s,%s,%s,%s',
                $share->share_id,
                $share->team_code,
                $share->team_name,
                $share->user->email ?? 'N/A',
                $share->formatted_value,
                $share->status,
                $share->purchase_date?->format('Y-m-d') ?? 'N/A',
                '"' . str_replace('"', '""', $share->notes ?? '') . '"'
            ) . "\n";
        }
        
        $filename = 'all_shares_export_' . date('Y-m-d_H-i-s') . '.csv';
        
        return response($csv)
            ->header('Content-Type', 'text/csv; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
            
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to export shares: ' . $e->getMessage(),
        ], 500);
    }
}
}
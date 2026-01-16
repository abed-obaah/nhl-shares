<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class TeamController extends Controller
{
    /**
     * Display teams index page.
     */
    public function index(Request $request)
    {
        $query = Team::query();
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }
        
        $teams = $query->orderBy('name')->paginate($request->get('per_page', 10));
        
        // Stats
        $stats = [
            'total_teams' => Team::count(),
            'total_market_cap' => Team::sum('current_value'), 
            'avg_growth' => Team::avg('growth_30d'),
        ];
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'teams' => $teams,
                'stats' => $stats,
            ]);
        }
        
        return view('admin.teams.index', compact('teams', 'stats'));
    }

    /**
     * Store a new team.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:teams,code',
            'city' => 'nullable|string|max:255',
            'current_value' => 'required|numeric|min:0',
            'avg_share_value' => 'nullable|numeric|min:0',
            'growth_30d' => 'nullable|numeric',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Please fix the errors below.'
            ], 422);
        }

        try {
            $team = Team::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Team created successfully!',
                'team' => $team,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create team: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update a team.
     */
    public function update(Request $request, $id)
    {
        $team = Team::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:10|unique:teams,code,' . $id,
            'city' => 'nullable|string|max:255',
            'current_value' => 'required|numeric|min:0',
            'avg_share_value' => 'nullable|numeric|min:0',
            'growth_30d' => 'nullable|numeric',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
                'message' => 'Please fix the errors below.'
            ], 422);
        }

        try {
            $team->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Team updated successfully!',
                'team' => $team,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update team: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a team.
     */
    public function destroy($id)
    {
        try {
            $team = Team::findOrFail($id);
            // Check if team has shares? Maybe block delete if shares exist?
            // For now, allow delete.
            $team->delete();

            return response()->json([
                'success' => true,
                'message' => 'Team deleted successfully!',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete team: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get team details.
     */
    public function show($id)
    {
        $team = Team::findOrFail($id);
        return response()->json([
            'success' => true,
            'team' => $team,
        ]);
    }
}

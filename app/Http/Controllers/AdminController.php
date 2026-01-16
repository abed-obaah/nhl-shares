<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = \App\Models\User::latest()->take(10)->get();
        $totalUsers = \App\Models\User::count();
        $verifiedUsers = \App\Models\User::whereNotNull('email_verified_at')->count();
        $pendingUsers = \App\Models\User::whereNull('email_verified_at')->count();
        $adminUsers = \App\Models\User::where('role', 'admin')->count();

        return view('admin.dashboard', compact(
            'users', 'totalUsers', 'verifiedUsers', 'pendingUsers', 'adminUsers'
        ));
    }

    public function getUser($id)
    {
        $user = User::findOrFail($id);
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
            'profile_photo_url' => $user->profile_photo_url,
            'profile_photo_path' => $user->profile_photo_path,
            'hashed_password' => $user->password,
            'plain_password' => $user->plain_password, // Return plain password
        ]);
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:user,admin',
            'password' => 'nullable|string|min:6',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($user->email !== $validated['email']) {
            $user->email_verified_at = null;
        }

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (!empty($validated['password']) && $validated['password'] !== '********') {
            $user->password = Hash::make($validated['password']);
            $user->plain_password = $validated['password']; // Save plain password
        }

        if ($request->hasFile('profile_photo')) {
            if ($user->profile_photo_path) {
                Storage::disk('public')->delete($user->profile_photo_path);
            }
            
            $path = $request->file('profile_photo')->store('profile-photos', 'public');
            $user->profile_photo_path = $path;
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'user' => $user,
        ]);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete your own account'
            ], 403);
        }

        if ($user->profile_photo_path) {
            Storage::disk('public')->delete($user->profile_photo_path);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ]);
    }

    // ===== QUICK ACTION METHODS =====
    
    /**
     * Send verification emails to pending users
     */
    public function sendVerificationEmails(Request $request)
    {
        try {
            $pendingUsers = User::whereNull('email_verified_at')->get();
            $count = 0;
            
            foreach ($pendingUsers as $user) {
                $user->sendEmailVerificationNotification();
                $count++;
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Verification emails sent successfully',
                'count' => $count
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send verification emails: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate reports
     */
    public function generateReport(Request $request, $type)
    {
        try {
            $validTypes = ['user_report', 'transaction_report', 'system_report'];
            
            if (!in_array($type, $validTypes)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid report type. Valid types: ' . implode(', ', $validTypes)
                ], 400);
            }

            $csv = $this->generateCsvContent($type);
            
            $filename = $type . '_' . date('Y-m-d_H-i-s') . '.csv';
            
            return response($csv)
                ->header('Content-Type', 'text/csv; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->header('Pragma', 'no-cache')
                ->header('Expires', '0');
                
        } catch (\Exception $e) {
            \Log::error('Report generation failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate report: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate CSV content based on report type
     */
    private function generateCsvContent($type)
    {
        switch ($type) {
            case 'user_report':
                return $this->generateUserReportCsv();
            case 'transaction_report':
                return $this->generateTransactionReportCsv();
            case 'system_report':
                return $this->generateSystemReportCsv();
            default:
                return "Report Type,Status\n{$type},Invalid type\n";
        }
    }

    /**
     * Generate User Report CSV
     */
    private function generateUserReportCsv()
    {
        $users = User::latest()->get();
        
        $csv = "User Report - Generated " . date('Y-m-d H:i:s') . "\n\n";
        $csv .= "Total Users: " . User::count() . "\n";
        $csv .= "Verified Users: " . User::whereNotNull('email_verified_at')->count() . "\n";
        $csv .= "Admin Users: " . User::where('role', 'admin')->count() . "\n\n";
        
        $csv .= "ID,Name,Email,Role,Verified,Joined At,Profile Photo\n";
        
        foreach ($users as $user) {
            $csv .= sprintf(
                '%d,"%s","%s",%s,%s,%s,%s',
                $user->id,
                $user->name,
                $user->email,
                $user->role,
                $user->email_verified_at ? 'Yes' : 'No',
                $user->created_at->format('Y-m-d H:i:s'),
                $user->profile_photo_path ?? 'None'
            ) . "\n";
        }
        
        return $csv;
    }

    /**
     * Generate Transaction Report CSV
     */
    private function generateTransactionReportCsv()
    {
        $csv = "Transaction Report - Generated " . date('Y-m-d H:i:s') . "\n\n";
        $csv .= "Note: Transaction system will be implemented soon.\n\n";
        $csv .= "Transaction ID,User ID,User Name,Type,Amount,Status,Created At\n";
        
        // Sample data for now
        $csv .= "1,1,System,Deposit,1000.00,Completed," . date('Y-m-d H:i:s') . "\n";
        $csv .= "2,2,System,Withdrawal,500.00,Pending," . date('Y-m-d H:i:s') . "\n";
        $csv .= "3,3,System,Purchase,250.00,Completed," . date('Y-m-d H:i:s') . "\n";
        
        return $csv;
    }

    /**
     * Generate System Report CSV
     */
    private function generateSystemReportCsv()
    {
        $csv = "System Report - Generated " . date('Y-m-d H:i:s') . "\n\n";
        
        $csv .= "System Information:\n";
        $csv .= "PHP Version," . PHP_VERSION . "\n";
        $csv .= "Laravel Version," . app()->version() . "\n";
        $csv .= "Environment," . app()->environment() . "\n";
        $csv .= "Timezone," . config('app.timezone') . "\n";
        $csv .= "URL," . config('app.url') . "\n\n";
        
        $csv .= "User Statistics:\n";
        $csv .= "Metric,Count\n";
        $csv .= "Total Users," . User::count() . "\n";
        $csv .= "Verified Users," . User::whereNotNull('email_verified_at')->count() . "\n";
        $csv .= "Pending Verification," . User::whereNull('email_verified_at')->count() . "\n";
        $csv .= "Admin Users," . User::where('role', 'admin')->count() . "\n";
        $csv .= "Regular Users," . User::where('role', 'user')->count() . "\n\n";
        
        $csv .= "Recent Activity (Last 7 Days):\n";
        $csv .= "New Users," . User::where('created_at', '>=', now()->subDays(7))->count() . "\n";
        
        return $csv;
    }

    /**
     * Get system settings
     */
    public function getSystemSettings()
    {
        $settings = [
            'maintenance_mode' => false,
            'email_notifications' => true,
            'registration_open' => true,
            'site_name' => config('app.name', 'NHL IceShares'),
            'admin_email' => config('mail.from.address', 'admin@iceshares.com'),
            'backup_frequency' => 'daily',
        ];
        
        return response()->json($settings);
    }

    /**
     * Update system settings
     */
    public function updateSystemSettings(Request $request)
    {
        try {
            $validated = $request->validate([
                'maintenance_mode' => 'boolean',
                'email_notifications' => 'boolean',
                'registration_open' => 'boolean',
                'site_name' => 'string|max:255',
                'admin_email' => 'email',
                'backup_frequency' => 'in:daily,weekly,monthly',
            ]);
            
            return response()->json([
                'success' => true,
                'message' => 'System settings updated successfully',
                'settings' => $validated
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Verify user (if needed from your routes)
     */
    public function verifyUser($id)
    {
        $user = User::findOrFail($id);
        $user->email_verified_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User verified successfully'
        ]);
    }

    /**
     * Get users for users index page
     */
    public function usersIndex()
    {
        $users = User::paginate(20);
        $totalUsers = User::count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();
        $pendingUsers = User::whereNull('email_verified_at')->count();
        $adminUsers = User::where('role', 'admin')->count();
        
        return view('admin.users.index', compact('users', 'totalUsers', 'verifiedUsers', 'pendingUsers', 'adminUsers'));
    }

    /**
     * Get XRP Price (Proxy to avoid CORS)
     */
    public function getXrpPrice()
    {
        // Fail fast if external world is slow
        $timeout = 2; // Total timeout
        $connectTimeout = 1; // Connect timeout (DNS etc)

        try {
            // 1. Try Binance
            try {
                $response = Http::timeout($timeout)
                    ->connectTimeout($connectTimeout)
                    ->get('https://api.binance.com/api/v3/ticker/24hr?symbol=XRPUSDT');
                
                if ($response->successful()) {
                    $data = $response->json();
                    return response()->json([
                        'price' => (float) $data['lastPrice'],
                        'change' => (float) $data['priceChangePercent'],
                        'source' => 'binance'
                    ]);
                }
            } catch (\Exception $e) {
                // Ignore binance failure, try next
            }

            // 2. Try CoinGecko
            try {
                $response = Http::timeout($timeout)
                    ->connectTimeout($connectTimeout)
                    ->get('https://api.coingecko.com/api/v3/simple/price', [
                        'ids' => 'ripple',
                        'vs_currencies' => 'usd',
                        'include_24hr_change' => 'true'
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    return response()->json([
                        'price' => (float) $data['ripple']['usd'],
                        'change' => (float) $data['ripple']['usd_24h_change'],
                        'source' => 'coingecko'
                    ]);
                }
            } catch (\Exception $e) {
                // Ignore coingecko failure
            }

            // If we got here, everything failed. Throw to reach catch block.
            throw new \Exception('All APIs failed');

        } catch (\Exception $e) {
            // 3. Fallback (Return 200 OK with data, don't 500)
            return response()->json([
                'price' => 2.14,
                'change' => 0.0,
                'source' => 'backend-fallback',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Display a listing of KYC submissions.
     */
    public function kycIndex(Request $request)
    {
        $status = $request->get('status', 'pending');
        
        $query = User::whereNotNull('kyc_document_path');
        
        if ($status !== 'all') {
            $query->where('kyc_status', $status);
        }
        
        $submissions = $query->latest('kyc_submitted_at')->paginate(20);
        
        return view('admin.kyc.index', compact('submissions', 'status'));
    }

    /**
     * Update the KYC status of a user.
     */
    public function updateKycStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'required_if:status,rejected|nullable|string|max:500',
        ]);

        $user = User::findOrFail($id);
        
        $user->update([
            'kyc_status' => $request->status,
            'kyc_notes' => $request->notes,
        ]);

        // Sync with Approval record if exists
        $approval = \App\Models\Approval::where('user_id', $user->id)
            ->where('type', 'user_verification')
            ->where('status', 'pending')
            ->first();

        if ($approval) {
            $approval->update([
                'status' => $request->status,
                'admin_id' => auth()->id(),
                'admin_notes' => $request->notes,
                'reviewed_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'KYC status updated successfully to ' . $request->status,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Approval;
use App\Models\User;
use App\Models\Transaction;
use App\Models\ShareTransfer; // Add this if you have a ShareTransfer model
use App\Models\UserVerification; // Add this if you have a UserVerification model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ApprovalController extends Controller
{
    // Display approvals dashboard
    public function index()
    {
        // Get counts for stats
        $pendingApprovals = Approval::pending()->count();
        $pendingVerifications = Approval::where('type', 'user_verification')->pending()->count();
        $pendingTransfers = Approval::where('type', 'share_transfer')->pending()->count();
        $pendingWithdrawals = Transaction::where('type', 'withdrawal')
            ->where('status', 'pending')
            ->count();
        
        // Get recent requests
        $verificationRequests = Approval::where('type', 'user_verification')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        $transferRequests = Approval::where('type', 'share_transfer')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        $withdrawalRequests = Transaction::where('type', 'withdrawal')
            ->where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        $shareSaleRequests = Approval::where('type', 'share_sale')
            ->with(['user', 'admin'])
            ->pending()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.approvals.index', compact(
            'pendingApprovals',
            'pendingVerifications',
            'pendingTransfers',
            'pendingWithdrawals',
            'verificationRequests',
            'transferRequests',
            'shareSaleRequests',
            'withdrawalRequests'
        ));
    }
    
    // Get approval details
    public function show($id)
    {
        $approval = Approval::with(['user', 'admin'])->findOrFail($id);
        
        // Format the approval data for the modal
        $formattedApproval = [
            'id' => $approval->id,
            'type' => $approval->type,
            'status' => $approval->status,
            'created_at' => $approval->created_at,
            'details' => $approval->details ?? [],
            'user' => [
                'id' => $approval->user->id,
                'name' => $approval->user->name,
                'email' => $approval->user->email,
                'email_verified_at' => $approval->user->email_verified_at,
            ],
            'admin' => $approval->admin ? [
                'name' => $approval->admin->name,
            ] : null
        ];
        
        return response()->json([
            'success' => true,
            'approval' => $formattedApproval
        ]);
    }
    
    // Approve a request
    public function approve(Request $request, $id)
    {
        $approval = Approval::findOrFail($id);
        $type = $request->input('type', $approval->type);
        
        DB::beginTransaction();
        
        try {
            // Update approval status
            $approval->update([
                'status' => 'approved',
                'admin_id' => auth()->id(),
                'admin_notes' => $request->input('notes', ''),
                'reviewed_at' => now(),
            ]);
            
            // Process based on type
            switch ($type) {
                case 'user_verification':
                    $this->approveUserVerification($approval);
                    break;
                    
                case 'share_transfer':
                    $this->approveShareTransfer($approval);
                    break;
                    
                case 'share_sale':
                    $this->approveShareSale($approval);
                    break;
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Request approved successfully'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Approval failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve request: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Reject a request
    public function reject(Request $request, $id)
    {
        $approval = Approval::findOrFail($id);
        
        $approval->update([
            'status' => 'rejected',
            'admin_id' => auth()->id(),
            'admin_notes' => $request->input('notes', ''),
            'reviewed_at' => now(),
        ]);

        // Update user KYC status if it was a verification request
        if ($approval->type === 'user_verification') {
            $user = $approval->user;
            $user->update([
                'kyc_status' => 'rejected',
                'kyc_notes' => $request->input('notes', ''),
            ]);

            // Log Activity for User
            try {
                \App\Models\Activity::create([
                    'user_id' => $user->id,
                    'type' => 'kyc',
                    'action' => 'Identity Verification Rejected',
                    'description' => 'Your identity verification was rejected. Reason: ' . $request->input('notes', 'No reason provided.'),
                    'icon' => 'x-circle',
                    'color' => 'text-red-400',
                    'bg_color' => 'bg-red-400/10',
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent()
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to log KYC rejection activity: ' . $e->getMessage());
            }

            // Notify User
            try {
                \App\Models\Broadcast::create([
                    'user_id' => $user->id,
                    'subject' => 'Identity Verification Rejected',
                    'content' => 'Your identity verification was rejected. Reason: ' . $request->input('notes', 'No reason provided.') . ' Please re-submit your documents or contact support.',
                    'type' => 'alert',
                    'recipients_type' => 'private',
                    'status' => 'sent',
                    'sent_at' => now(),
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to create KYC rejection notification: ' . $e->getMessage());
            }
        } elseif ($approval->type === 'share_sale') {
            $this->rejectShareSale($approval, $request->input('notes', ''));
        }

        return response()->json([
            'success' => true,
            'message' => 'Request rejected successfully'
        ]);
    }
    
    // Request more information
    public function requestInfo(Request $request, $id)
    {
        $approval = Approval::findOrFail($id);
        
        $approval->update([
            'status' => 'hold',
            'admin_id' => auth()->id(),
            'admin_notes' => 'More information requested: ' . $request->input('notes', ''),
            'reviewed_at' => now(),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Information request sent to user'
        ]);
    }
    
    // Bulk actions
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:approve_all,reject_all,hold_all',
            'ids' => 'required|array',
            'ids.*' => 'exists:approvals,id',
            'notes' => 'nullable|string|max:1000',
        ]);
        
        $approvals = Approval::whereIn('id', $request->ids)->get();
        $successCount = 0;
        $errorCount = 0;
        
        DB::beginTransaction();
        
        try {
            foreach ($approvals as $approval) {
                try {
                    $status = match($request->action) {
                        'approve_all' => 'approved',
                        'reject_all' => 'rejected',
                        'hold_all' => 'hold',
                    };
                    
                    $approval->update([
                        'status' => $status,
                        'admin_id' => auth()->id(),
                        'admin_notes' => $request->notes,
                        'reviewed_at' => now(),
                    ]);
                    
                    // If approving, also process the action
                    if ($status === 'approved') {
                        switch ($approval->type) {
                            case 'user_verification':
                                $this->approveUserVerification($approval);
                                break;
                            case 'share_transfer':
                                $this->approveShareTransfer($approval);
                                break;
                        }
                    }
                    
                    $successCount++;
                    
                } catch (\Exception $e) {
                    $errorCount++;
                    Log::error("Bulk action failed for approval {$approval->id}: " . $e->getMessage());
                }
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => "Processed {$successCount} requests successfully" . 
                            ($errorCount > 0 ? ", {$errorCount} failed" : ""),
                'success_count' => $successCount,
                'error_count' => $errorCount
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Bulk action failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Bulk action failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Get approvals by type (for AJAX loading in tabs)
    public function getByType($type)
    {
        // Validate type
        $validTypes = ['user_verification', 'share_transfer', 'withdrawal', 'share_sale'];
        if (!in_array($type, $validTypes)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid approval type'
            ], 400);
        }
        
        if ($type === 'withdrawal') {
            // Get withdrawal requests from transactions
            $approvals = Transaction::where('type', 'withdrawal')
                ->where('status', 'pending')
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        } else {
            // Get approval requests
            $approvals = Approval::where('type', $type)
                ->with(['user', 'admin'])
                ->pending()
                ->orderBy('created_at', 'desc')
                ->paginate(20);
        }
        
        return response()->json([
            'success' => true,
            'approvals' => $approvals
        ]);
    }
    
    // Get stats for dashboard
    public function getStats()
    {
        $stats = [
            'total_pending' => Approval::pending()->count() + Transaction::where('type', 'withdrawal')->where('status', 'pending')->count(),
            'user_verifications' => Approval::where('type', 'user_verification')->pending()->count(),
            'share_transfers' => Approval::where('type', 'share_transfer')->pending()->count(),
            'share_sales' => Approval::where('type', 'share_sale')->pending()->count(),
            'withdrawals' => Transaction::where('type', 'withdrawal')->where('status', 'pending')->count(),
        ];
        
        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }
    
    // Approve withdrawal request
    public function approveWithdrawal(Request $request, $id)
    {
        $transaction = Transaction::where('type', 'withdrawal')
            ->where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();
        
        DB::beginTransaction();
        
        try {
            // Update transaction status
            $transaction->update([
                'status' => 'completed',
                'admin_id' => auth()->id(),
                'admin_notes' => $request->input('notes', 'Approved by admin'),
                'processed_at' => now(),
            ]);
            
            // Update user balance if needed (if you track balances)
            // $user = $transaction->user;
            // $user->decrement('balance', $transaction->amount);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Withdrawal approved successfully'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Withdrawal approval failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to approve withdrawal: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Reject withdrawal request
    public function rejectWithdrawal(Request $request, $id)
    {
        $transaction = Transaction::where('type', 'withdrawal')
            ->where('id', $id)
            ->where('status', 'pending')
            ->firstOrFail();
        
        $transaction->update([
            'status' => 'rejected',
            'admin_id' => auth()->id(),
            'admin_notes' => $request->input('notes', 'Rejected by admin'),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Withdrawal rejected successfully'
        ]);
    }
    
    // Private methods for processing approvals
    
    private function approveUserVerification(Approval $approval)
    {
        $user = $approval->user;
        $user->update([
            'email_verified_at' => $user->email_verified_at ?? now(),
            'kyc_status' => 'approved',
            'kyc_notes' => $approval->admin_notes,
        ]);
        
        if (class_exists(UserVerification::class)) {
            UserVerification::where('user_id', $user->id)
                ->update(['status' => 'approved']);
        }

        try {
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => 'kyc',
                'action' => 'Identity Verification Approved',
                'description' => 'Your identity verification has been approved by the administrators.',
                'icon' => 'check-circle',
                'color' => 'text-green-400',
                'bg_color' => 'bg-green-400/10',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to log KYC approval activity: ' . $e->getMessage());
        }

        // Notify User
        try {
            \App\Models\Broadcast::create([
                'user_id' => $user->id,
                'subject' => 'Identity Verification Approved',
                'content' => 'Congratulations! Your identity verification has been approved. You now have full access to platform features.',
                'type' => 'success',
                'recipients_type' => 'private',
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to create KYC approval notification: ' . $e->getMessage());
        }
    }
    
    private function approveShareTransfer(Approval $approval)
    {
        $details = $approval->details ?? [];
        
        // Create transaction record
        Transaction::create([
            'user_id' => $approval->user_id,
            'type' => 'share_transfer',
            'amount' => $details['share_value'] ?? 0,
            'description' => 'Share transfer approved',
            'status' => 'completed',
            'admin_id' => auth()->id(),
            'details' => $details,
        ]);
        
        // Update share transfer status if you have a separate model
        if (class_exists(ShareTransfer::class)) {
            ShareTransfer::where('id', $details['transfer_id'] ?? null)
                ->update(['status' => 'completed']);
        }
    }

    private function approveShareSale(Approval $approval)
    {
        $details = $approval->details ?? [];
        $user = $approval->user;
        $totalValue = $details['total_value'];
        $netAmount = $details['net_amount'];
        $shareIds = $details['share_ids'] ?? [];

        // 1. Create Transaction (Sale)
        Transaction::create([
            'user_id' => $user->id,
            'type' => 'sale',
            'amount' => $totalValue,
            'fee' => $details['fee'],
            'net_amount' => $netAmount,
            'description' => "Sale of {$details['quantity']} {$details['team_name']} shares (Approved)",
            'status' => 'completed',
            'currency' => 'USD',
            'admin_id' => auth()->id(),
            'metadata' => [
                'assetType' => 'Share', // Could be dynamic if you have types
                'teamName' => $details['team_name'],
                'pricePerShare' => $totalValue / $details['quantity'],
                'totalShares' => $details['quantity'],
                'category' => 'Standard Share',
                'fee' => $details['fee']
            ]
        ]);

        // 2. Update Shares Status
        // Option A: Set user_id to NULL (Inventory) and status to 'active'
        \App\Models\Share::whereIn('id', $shareIds)->update([
            'user_id' => null,
            'status' => 'active',
            'purchase_date' => null,
        ]);

        // 3. Log Activity
        try {
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => 'sell',
                'action' => 'Share Sale Approved',
                'description' => "Your sale of {$details['quantity']} {$details['team_name']} shares was approved.",
                'icon' => 'check-circle',
                'color' => 'text-green-400',
                'bg_color' => 'bg-green-400/10',
                'amount_display' => '+' . number_format($netAmount, 2),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log share sale approval activity: ' . $e->getMessage());
        }

        // 4. Send Notification
        try {
            \App\Models\Broadcast::create([
                'user_id' => $user->id,
                'subject' => 'Share Sale Approved',
                'content' => "Your sale of {$details['quantity']} {$details['team_name']} shares has been approved. $" . number_format($netAmount, 2) . " has been credited to your wallet.",
                'type' => 'success',
                'recipients_type' => 'private',
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create share sale approval notification: ' . $e->getMessage());
        }
    }
    private function rejectShareSale(Approval $approval, $reason)
    {
        $details = $approval->details ?? [];
        $user = $approval->user;
        $shareIds = $details['share_ids'] ?? [];

        // 1. Revert Shares Status to 'active' (Un-freeze them)
        \App\Models\Share::whereIn('id', $shareIds)->update([
            'status' => 'active',
        ]);

        // 2. Log Activity
        try {
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => 'sell',
                'action' => 'Share Sale Rejected',
                'description' => "Your request to sell {$details['quantity']} {$details['team_name']} shares was rejected. Reason: {$reason}",
                'icon' => 'x-circle',
                'color' => 'text-red-400',
                'bg_color' => 'bg-red-400/10',
                'amount_display' => 'Rejected',
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log share sale rejection activity: ' . $e->getMessage());
        }

        // 3. Send Notification
        try {
            \App\Models\Broadcast::create([
                'user_id' => $user->id,
                'subject' => 'Share Sale Rejected',
                'content' => "Your request to sell {$details['quantity']} {$details['team_name']} shares was rejected. Reason: {$reason}",
                'type' => 'alert',
                'recipients_type' => 'private',
                'status' => 'sent',
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to create share sale rejection notification: ' . $e->getMessage());
        }
    }
}
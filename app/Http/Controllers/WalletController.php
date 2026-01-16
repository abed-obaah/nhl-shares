<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class WalletController extends Controller
{
    // Admin wallet index page
    public function adminIndex(Request $request)
    {
        return $this->adminDashboard($request);
    }

    // Admin wallet dashboard data (returns view)
    public function adminDashboard(Request $request)
    {
        // Calculate platform totals
        $platformBalance = Wallet::sum('balance');
        $platformAvailable = Wallet::sum('available_balance');
        $platformEscrow = Wallet::sum('escrow_balance');
        $activeWalletsCount = Wallet::count();
        
        // Recent transactions with Filter
        $query = Transaction::with(['user', 'admin'])
            ->latest();

        if ($request->has('type') && !empty($request->type)) {
            $query->where('type', $request->type);
        }

        $recentTransactions = $query->take(10)->get();
        
        // Pending withdrawals
        $pendingWithdrawals = Transaction::with(['user'])
            ->where('type', 'withdrawal')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
        
        // Daily stats
        $today = now()->startOfDay();
        $dailyDeposits = Transaction::where('type', 'deposit')
            ->where('status', 'completed')
            ->where('created_at', '>=', $today)
            ->sum('amount');
            
        $dailyWithdrawals = Transaction::where('type', 'withdrawal')
            ->where('status', 'completed')
            ->where('created_at', '>=', $today)
            ->sum('amount');
            
        $dailyFees = Transaction::where('type', 'fee')
            ->where('created_at', '>=', $today)
            ->sum('amount');
        
        return view('admin.wallet.index', compact(
            'platformBalance',
            'platformAvailable',
            'platformEscrow',
            'activeWalletsCount',
            'recentTransactions',
            'pendingWithdrawals',
            'dailyDeposits',
            'dailyWithdrawals',
            'dailyFees'
        ));
    }

    // Regular user wallet page
    public function userIndex()
    {
        $user = Auth::user();
        $wallet = $user->wallet;
        
        // Get user's transactions
        $transactions = Transaction::where('user_id', $user->id)
            ->orWhere('related_user_id', $user->id)
            ->latest()
            ->paginate(20);
        
        return view('wallet.index', compact('user', 'wallet', 'transactions'));
    }

    // Admin wallet dashboard API data (JSON)
    public function adminDashboardData()
    {
        $users = User::with('wallet')->latest()->take(8)->get();
        $platformBalance = Wallet::sum('balance');
        $platformAvailable = Wallet::sum('available_balance');
        $platformEscrow = Wallet::sum('escrow_balance');
        
        $recentTransactions = Transaction::with(['user', 'admin'])
            ->latest()
            ->take(10)
            ->get();
        
        $pendingWithdrawals = Transaction::with(['user'])
            ->where('type', 'withdrawal')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();
        
        $today = now()->startOfDay();
        $dailyDeposits = Transaction::where('type', 'deposit')
            ->where('status', 'completed')
            ->where('created_at', '>=', $today)
            ->sum('amount');
            
        $dailyWithdrawals = Transaction::where('type', 'withdrawal')
            ->where('status', 'completed')
            ->where('created_at', '>=', $today)
            ->sum('amount');
            
        $dailyFees = Transaction::where('type', 'fee')
            ->where('created_at', '>=', $today)
            ->sum('amount');
        
        return response()->json([
            'success' => true,
            'data' => [
                'users' => $users,
                'platformBalance' => $platformBalance,
                'platformAvailable' => $platformAvailable,
                'platformEscrow' => $platformEscrow,
                'recentTransactions' => $recentTransactions,
                'pendingWithdrawals' => $pendingWithdrawals,
                'dailyDeposits' => $dailyDeposits,
                'dailyWithdrawals' => $dailyWithdrawals,
                'dailyFees' => $dailyFees
            ]
        ]);
    }
    
    // Get user for transaction
    public function getUser(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
        
        return response()->json([
            'success' => true,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'wallet' => $user->wallet
            ]
        ]);
    }
    
    // Request Withdrawal (User)
    public function requestWithdrawal(Request $request)
    {
        $request->validate([
            'xrp_amount' => 'required|numeric|min:0.000001',
            'wallet_address' => 'required|string|min:20',
        ]);

        $user = Auth::user();
        $wallet = $user->wallet;

        $price = 0;
        try {
            $response = Http::timeout(2)->get('https://api.binance.com/api/v3/ticker/24hr?symbol=XRPUSDT');
            if ($response->successful()) {
                $price = $response->json()['lastPrice'];
            } else {
                 throw new \Exception('Binance failed');
            }
        } catch (\Exception $e) {
            try {
                 $response = Http::timeout(2)->get('https://api.coingecko.com/api/v3/simple/price?ids=ripple&vs_currencies=usd');
                 $price = $response->json()['ripple']['usd'];
            } catch (\Exception $ex) {
                // Fallback price if API fails matches dashboard roughly
                $price = 2.14; 
            }
        }

        $usdAmount = $request->xrp_amount * $price;

        // Check minimum withdrawal amount
        $minWithdrawal = (float) setting('payment_min_withdrawal', 10.00);
        if ($usdAmount < $minWithdrawal) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum withdrawal amount is $' . number_format($minWithdrawal, 2) . '. Your request is $' . number_format($usdAmount, 2) . '.'
            ], 400);
        }

        if ($wallet->available_balance < $usdAmount) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance. You need $' . number_format($usdAmount, 2) . ' (Approx. ' . $request->xrp_amount . ' XRP)'
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Deduct from Balance and Available, Add to Escrow
            $wallet->balance -= $usdAmount;
            $wallet->available_balance -= $usdAmount;
            $wallet->escrow_balance += $usdAmount;
            $wallet->save();

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'transaction_id' => 'TX-' . date('Ymd') . '-' . strtoupper(uniqid()),
                'type' => 'withdrawal',
                'amount' => $usdAmount,
                'net_amount' => $usdAmount, 
                'description' => 'Withdrawal of ' . $request->xrp_amount . ' XRP to ' . $request->wallet_address,
                'status' => 'pending',
                'metadata' => [
                    'toAddress' => $request->wallet_address,
                    'xrpAmount' => $request->xrp_amount,
                    'networkFee' => '0.00000 XRP' // Or whatever standard fee
                ]
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Withdrawal requested successfully. Waiting for approval.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    // Create new transaction
    public function createTransaction(Request $request)
{
    $request->validate([
        'type' => 'required|in:deposit,withdrawal,transfer,fee,bonus,refund',
        'amount' => 'required|numeric|min:0.01',
        'user_email' => 'required|email|exists:users,email',
        'description' => 'nullable|string|max:500',
        'related_user_email' => 'nullable|email|exists:users,email',
    ]);
    
    // Additional validation for transfers
    if ($request->type === 'transfer') {
        $request->validate([
            'related_user_email' => 'required|email|exists:users,email|different:user_email',
        ]);
    }
    
    DB::beginTransaction();
    
    try {
        $user = User::where('email', $request->user_email)->first();
        $adminId = Auth::id();
        
        // Ensure user has a wallet, create if not exists
        if (!$user->wallet) {
            $user->wallet()->create([
                'balance' => 0,
                'available_balance' => 0,
                'escrow_balance' => 0,
                'currency' => 'USD',
                'status' => 'active'
            ]);
            $user->load('wallet'); // Reload the relationship
        }
        
        // Calculate net amount (for deposits, it's usually the same as amount)
        $netAmount = $request->amount;
        
        // For withdrawals with fees, you might deduct fees
        if ($request->type === 'withdrawal') {
            // Use commission_sell setting (as percentage) or a flat fee
            $feePercent = setting('commission_sell', 2.0) / 100;
            $fee = $request->amount * $feePercent;
            $netAmount = $request->amount - $fee;
        }
        
        // Generate unique transaction ID
        $transactionId = 'TX-' . date('Ymd') . '-' . strtoupper(uniqid());

        // Determine status: Admin withdrawals are completed immediately
        $status = 'completed'; 
        if ($request->type === 'withdrawal') {
            // If it's a regular user requesting withdrawal (future proofing), it would be pending
            // But this controller method is likely used by admins. 
            // Let's assume for now this endpoint is hit by the Admin Panel.
            // If the current user is admin, it's completed.
            $currentUser = Auth::user();
            if ($currentUser && $currentUser->role !== 'admin') {
                $status = 'pending';
            }
        }
        
        $transactionData = [
            'user_id' => $user->id,
            'admin_id' => $adminId,
            'type' => $request->type,
            'amount' => $request->amount,
            'net_amount' => $netAmount,
            'description' => $request->description,
            'status' => $status,
            'transaction_id' => $transactionId,
        ];
        
        // For transfers, set related user
        if ($request->type === 'transfer' && $request->related_user_email) {
            $relatedUser = User::where('email', $request->related_user_email)->first();
            $transactionData['related_user_id'] = $relatedUser->id;
            
            // Ensure related user has a wallet too
            if (!$relatedUser->wallet) {
                $relatedUser->wallet()->create([
                    'balance' => 0,
                    'available_balance' => 0,
                    'escrow_balance' => 0,
                    'currency' => 'USD',
                    'status' => 'active'
                ]);
                $relatedUser->load('wallet');
            }
            
            // Ensure user is not transferring to themselves
            if ($user->id === $relatedUser->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot transfer to the same user'
                ], 400);
            }
        }
        
        // Create transaction
        $transaction = Transaction::create($transactionData);

        // LOG ACTIVITY
        $activityIcon = 'refresh-cw';
        $activityColor = 'text-blue-400';
        $activityBg = 'bg-blue-400/10';
        $activityAction = 'Transaction';

        if ($transaction->type === 'deposit') {
            $activityIcon = 'arrow-down-left';
            $activityColor = 'text-green-400';
            $activityBg = 'bg-green-400/10';
            $activityAction = 'Received XRP';
        } elseif ($transaction->type === 'withdrawal') {
            $activityIcon = 'arrow-up-right';
            $activityColor = 'text-white';
            $activityBg = 'bg-white/5';
            $activityAction = 'Sent XRP';
        }

        try {
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => $transaction->type, // deposit, withdrawal
                'action' => $activityAction,
                'description' => $transaction->description,
                'amount_display' => ($transaction->type === 'withdrawal' ? '-' : '+') . '$' . number_format($transaction->amount, 2),
                'amount_sub_display' => $transaction->type === 'withdrawal' ? 'Pending' : 'Completed', // Or fetch XRP amount
                'icon' => $activityIcon,
                'color' => $activityColor,
                'bg_color' => $activityBg,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log activity: ' . $e->getMessage());
        }
        
        // Update wallet balances if not pending
        if ($transaction->status === 'completed') {
            $this->processTransaction($transaction, $user);
            
            // For transfers, update both users
            if ($request->type === 'transfer' && isset($relatedUser)) {
                $this->processTransfer($transaction, $user, $relatedUser);
            }
        }
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Transaction created successfully',
            'transaction' => $transaction
        ]);
        
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Transaction creation failed: ' . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'message' => 'Failed to create transaction: ' . $e->getMessage()
        ], 500);
    }
}
    
    // Process transaction
    private function processTransaction(Transaction $transaction, User $user)
    {
        $wallet = $user->wallet;
        
        switch ($transaction->type) {
            case 'deposit':
            case 'bonus':
            case 'refund':
                $wallet->balance += $transaction->amount;
                $wallet->available_balance += $transaction->amount;
                break;
                
            case 'withdrawal':
                if ($wallet->available_balance < $transaction->amount) {
                    throw new \Exception('Insufficient balance');
                }
                $wallet->balance -= $transaction->amount;
                $wallet->available_balance -= $transaction->amount;
                break;
                
            case 'fee':
                $wallet->balance -= $transaction->amount;
                $wallet->available_balance -= $transaction->amount;
                break;
        }
        
        $wallet->save();
    }
    
    // Process transfer between users
    private function processTransfer(Transaction $transaction, User $fromUser, User $toUser)
    {
        $fromWallet = $fromUser->wallet;
        $toWallet = $toUser->wallet;
        
        // Check if sender has sufficient balance
        if ($fromWallet->available_balance < $transaction->amount) {
            throw new \Exception('Insufficient balance for transfer');
        }
        
        // Deduct from sender
        $fromWallet->balance -= $transaction->amount;
        $fromWallet->available_balance -= $transaction->amount;
        $fromWallet->save();
        
        // Add to receiver
        $toWallet->balance += $transaction->amount;
        $toWallet->available_balance += $transaction->amount;
        $toWallet->save();
        
        // Create receiving transaction for recipient
        Transaction::create([
            'user_id' => $toUser->id,
            'admin_id' => $transaction->admin_id,
            'transaction_id' => 'TX-' . date('Ymd') . '-' . strtoupper(uniqid()),
            'type' => 'deposit',
            'amount' => $transaction->amount,
            'net_amount' => $transaction->amount, // Add net_amount here
            'description' => 'Transfer from ' . $fromUser->email,
            'status' => 'completed',
            'related_user_id' => $fromUser->id,
        ]);
    }
    
    // Approve withdrawal
    public function approveWithdrawal($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        if ($transaction->type !== 'withdrawal' || $transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid transaction'
            ], 400);
        }
        
        DB::beginTransaction();
        
        try {
            $user = $transaction->user;
            $wallet = $user->wallet;
            
            // Check if funds are in escrow (since we already deducted them in requestWithdrawal for USER requests)
            // But for ADMIN requests (old logic), they might not be?
            // Wait, this method is used by ADMIN to approve.
            // If the transaction is pending, it means it came from USER (via requestWithdrawal) OR Admin (but Admin is auto-complete now).
            // So Pending = User Request.
            // In requestWithdrawal, we DEDUCTED Balance and Available, and ADDED to Escrow.
            
            // So we just need to remove from Escrow.
            $wallet->escrow_balance -= $transaction->amount;
            
            // If escrow goes negative (shouldn't happen), log it?
            if ($wallet->escrow_balance < 0) $wallet->escrow_balance = 0;

            $wallet->save();
            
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
                'message' => 'Failed to approve withdrawal'
            ], 500);
        }
    }
    
    // Reject withdrawal
    public function rejectWithdrawal($id)
    {
        $transaction = Transaction::findOrFail($id);
        
        if ($transaction->type !== 'withdrawal' || $transaction->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Invalid transaction'
            ], 400);
        }
        
        DB::beginTransaction();
        try {
            $user = $transaction->user;
            $wallet = $user->wallet;

            // Refund logic:
            // We deducted Balance & Available, and added to Escrow.
            // So: Escrow -= Amount
            // Balance += Amount
            // Available += Amount
            
            $wallet->escrow_balance -= $transaction->amount;
            if ($wallet->escrow_balance < 0) $wallet->escrow_balance = 0;

            $wallet->balance += $transaction->amount;
            $wallet->available_balance += $transaction->amount;
            $wallet->save();

            $transaction->update([
                'status' => 'rejected',
                'admin_id' => Auth::id()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Withdrawal rejected and funds refunded.'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
             return response()->json([
                'success' => false,
                'message' => 'Error rejecting: ' . $e->getMessage()
            ], 500);
        }
    }
    
    // Get transaction details
    public function getTransaction($id)
    {
        $transaction = Transaction::with(['user', 'admin', 'relatedUser'])
            ->findOrFail($id);
            
        return response()->json([
            'success' => true,
            'transaction' => $transaction
        ]);
    }
    
    // Get all transactions
    public function getTransactions(Request $request)
    {
        $query = Transaction::with(['user', 'admin'])
            ->latest();
            
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $transactions = $query->paginate(20);
        
        return response()->json([
            'success' => true,
            'transactions' => $transactions
        ]);
    }
    
    // Search users by email
    public function searchUsers(Request $request)
    {
        $request->validate([
            'search' => 'required|string|min:2'
        ]);
        
        $users = User::where('email', 'like', '%' . $request->search . '%')
            ->orWhere('name', 'like', '%' . $request->search . '%')
            ->limit(10)
            ->get(['id', 'name', 'email']);
            
        return response()->json([
            'success' => true,
            'users' => $users
        ]);
    }

    /**
     * Connect a blockchain wallet to the user account
     */
    public function connect(Request $request)
    {
        $request->validate([
            'wallet_address' => 'required|string|regex:/^r[1-9A-HJ-NP-Za-km-z]{25,34}$/',
            'wallet_provider' => 'required|string|max:50',
        ]);

        $user = Auth::user();

        // Check if address is already used by another user
        $existing = User::where('wallet_address', $request->wallet_address)
            ->where('id', '!=', $user->id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'This wallet address is already connected to another account.'
            ], 400);
        }

        $user->update([
            'wallet_address' => $request->wallet_address,
            'wallet_provider' => $request->wallet_provider,
        ]);

        // Log activity
        try {
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => 'security',
                'action' => 'Wallet Connected',
                'description' => 'Connected ' . ucfirst($request->wallet_provider) . ' wallet: ' . $request->wallet_address,
                'icon' => 'link',
                'color' => 'text-purple-400',
                'bg_color' => 'bg-purple-400/10',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log wallet connection activity: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Wallet connected successfully'
        ]);
    }

    /**
     * Disconnect the currently connected wallet
     */
    public function disconnect(Request $request)
    {
        $user = Auth::user();

        if (!$user->wallet_address) {
            return response()->json([
                'success' => false,
                'message' => 'No wallet is currently connected.'
            ]);
        }

        $oldAddress = $user->wallet_address;
        $oldProvider = $user->wallet_provider;

        $user->update([
            'wallet_address' => null,
            'wallet_provider' => null,
        ]);

        // Log activity
        try {
            \App\Models\Activity::create([
                'user_id' => $user->id,
                'type' => 'security',
                'action' => 'Wallet Disconnected',
                'description' => 'Disconnected ' . ucfirst($oldProvider) . ' wallet: ' . $oldAddress,
                'icon' => 'unlink',
                'color' => 'text-gray-400',
                'bg_color' => 'bg-gray-400/10',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to log wallet disconnection activity: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Wallet disconnected successfully'
        ]);
    }
}
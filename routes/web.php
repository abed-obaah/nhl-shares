<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\SellSharesController;
use App\Http\Controllers\ValueTrackerController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\SharesController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    $shares = \App\Models\Share::active()->whereNull('user_id')->latest()->paginate(8);
    return view('welcome', compact('shares'));
});

// Email verification routes
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Dashboard route with role-based redirection
Route::get('/dashboard', function () {
    $user = Auth::user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/api/xrp-price', [AdminController::class, 'getXrpPrice'])->name('api.xrp-price');
    Route::post('/wallet/withdraw', [WalletController::class, 'requestWithdrawal'])->name('wallet.withdraw');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Activity
    Route::get('/activity', [\App\Http\Controllers\ActivityController::class, 'index'])->name('activity.index');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Main Dashboard - using controller
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Users Management
    Route::get('/users', function () {
        $users = \App\Models\User::paginate(20);
        $totalUsers = \App\Models\User::count();
        $verifiedUsers = \App\Models\User::whereNotNull('email_verified_at')->count();
        $pendingUsers = \App\Models\User::whereNull('email_verified_at')->count();
        $adminUsers = \App\Models\User::where('role', 'admin')->count();
        
        return view('admin.users.index', compact('users', 'totalUsers', 'verifiedUsers', 'pendingUsers', 'adminUsers'));
    })->name('users.index');
    
    // User AJAX endpoints
    Route::get('/users/{id}', [AdminController::class, 'getUser'])->name('users.show');
    Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('users.destroy');
    
    // ==== QUICK ACTION ROUTES ====
    Route::post('/send-verification-emails', [AdminController::class, 'sendVerificationEmails'])
        ->name('send-verification-emails');
    
    Route::post('/generate-report/{type}', [AdminController::class, 'generateReport'])
        ->name('generate-report');
    
    Route::get('/system-settings', [AdminController::class, 'getSystemSettings'])
        ->name('system-settings.get');
    Route::post('/system-settings', [AdminController::class, 'updateSystemSettings'])
        ->name('system-settings.update');
    
    // Other user management routes
    Route::post('/users/{id}/verify', function ($id) {
        $user = \App\Models\User::findOrFail($id);
        $user->email_verified_at = now();
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User verified successfully'
        ]);
    })->name('users.verify');
    
    Route::post('/users/{id}/suspend', function ($id) {
        $user = \App\Models\User::findOrFail($id);
        return response()->json([
            'success' => true,
            'message' => 'User suspended successfully'
        ]);
    })->name('users.suspend');

    // KYC Management
    Route::get('/kyc', [AdminController::class, 'kycIndex'])->name('kyc.index');
    Route::post('/kyc/{id}/status', [AdminController::class, 'updateKycStatus'])->name('kyc.status');

    // Shares Management
    Route::prefix('shares')->name('shares.')->group(function () {
        Route::get('/', [SharesController::class, 'index'])->name('index');
        Route::post('/', [SharesController::class, 'store'])->name('store');
        Route::get('/stats', [SharesController::class, 'getStats'])->name('stats');
        Route::get('/teams', [SharesController::class, 'getTeams'])->name('teams');
        Route::post('/bulk-action', [SharesController::class, 'bulkAction'])->name('bulk-action');
        Route::post('/export-all', [SharesController::class, 'exportAll'])->name('export-all');
        Route::get('/search-users', [SharesController::class, 'searchUsers'])->name('search-users');
        Route::get('/{id}', [SharesController::class, 'show'])->name('show');
        Route::put('/{id}', [SharesController::class, 'update'])->name('update');
        Route::delete('/{id}', [SharesController::class, 'destroy'])->name('destroy');
    });
    
    // Wallet Operations - Use the detailed controller routes
    // REMOVED: Route::get('/wallet', function () { return view('admin.wallet.index'); })->name('wallet.index');
    
    // Approvals Center
    Route::get('/approvals', function () { return view('admin.approvals.index'); })->name('approvals.index');
    
    // System Reports and Broadcast Messaging are now handled via controller route groups below
    
    
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/update', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset', [\App\Http\Controllers\Admin\SettingsController::class, 'reset'])->name('settings.reset');

    // Admin Wallet Routes - Using controller
    Route::prefix('wallet')->name('wallet.')->group(function () {
        // Main wallet index page
        Route::get('/', [WalletController::class, 'adminIndex'])->name('index');
        
        // Dashboard/data routes
        Route::get('/dashboard', [WalletController::class, 'adminDashboard'])->name('dashboard');
        
        // AJAX/API routes
        Route::post('/get-user', [WalletController::class, 'getUser'])->name('get-user');
        Route::post('/transaction', [WalletController::class, 'createTransaction'])->name('transaction.create');
        Route::post('/withdrawal/{id}/approve', [WalletController::class, 'approveWithdrawal'])->name('withdrawal.approve');
        Route::post('/withdrawal/{id}/reject', [WalletController::class, 'rejectWithdrawal'])->name('withdrawal.reject');
        Route::get('/transaction/{id}', [WalletController::class, 'getTransaction'])->name('transaction.show');
        Route::get('/transactions', [WalletController::class, 'getTransactions'])->name('transactions');
        Route::post('/search-users', [WalletController::class, 'searchUsers'])->name('search-users');
    });

    // Approvals Center
    Route::prefix('approvals')->name('approvals.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ApprovalController::class, 'index'])->name('index');
        Route::get('/stats', [\App\Http\Controllers\Admin\ApprovalController::class, 'getStats'])->name('stats');
        Route::get('/type/{type}', [\App\Http\Controllers\Admin\ApprovalController::class, 'getByType'])->name('by-type');
        Route::get('/{id}', [\App\Http\Controllers\Admin\ApprovalController::class, 'show'])->name('show');
        Route::post('/{id}/approve', [\App\Http\Controllers\Admin\ApprovalController::class, 'approve'])->name('approve');
        Route::post('/{id}/reject', [\App\Http\Controllers\Admin\ApprovalController::class, 'reject'])->name('reject');
        Route::post('/{id}/request-info', [\App\Http\Controllers\Admin\ApprovalController::class, 'requestInfo'])->name('request-info');
        Route::post('/bulk-action', [\App\Http\Controllers\Admin\ApprovalController::class, 'bulkAction'])->name('bulk-action');
    });

    // Admin Teams
    Route::prefix('teams')->name('teams.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\TeamController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Admin\TeamController::class, 'store'])->name('store');
        Route::get('/{id}', [\App\Http\Controllers\Admin\TeamController::class, 'show'])->name('show');
        Route::put('/{id}', [\App\Http\Controllers\Admin\TeamController::class, 'update'])->name('update');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\TeamController::class, 'destroy'])->name('destroy');
    });

    // Broadcast Messaging
    Route::prefix('broadcast')->name('broadcast.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\BroadcastController::class, 'index'])->name('index');
        Route::post('/', [\App\Http\Controllers\Admin\BroadcastController::class, 'store'])->name('store');
        Route::get('/{id}', [\App\Http\Controllers\Admin\BroadcastController::class, 'show'])->name('show');
        Route::delete('/{id}', [\App\Http\Controllers\Admin\BroadcastController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/resend', [\App\Http\Controllers\Admin\BroadcastController::class, 'resend'])->name('resend');
        Route::post('/mark-all-read', [\App\Http\Controllers\Admin\BroadcastController::class, 'markAllRead'])->name('mark-all-read');
        Route::get('/unread-count', [\App\Http\Controllers\Admin\BroadcastController::class, 'getUnreadCount'])->name('unread-count');
        Route::get('/audience-counts', [\App\Http\Controllers\Admin\BroadcastController::class, 'getAudienceCounts'])->name('audience-counts');
        Route::apiResource('templates', \App\Http\Controllers\Admin\BroadcastTemplateController::class);
     });

     // Reports routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::post('/generate', [ReportController::class, 'generate'])->name('generate');
        Route::get('/{id}/download', [ReportController::class, 'download'])->name('download');
        Route::get('/{id}/status', [ReportController::class, 'status'])->name('status');
        Route::post('/schedule', [ReportController::class, 'schedule'])->name('schedule');
        Route::get('/metrics', [ReportController::class, 'getMetrics'])->name('metrics');
        Route::get('/chart-data', [ReportController::class, 'getChartData'])->name('chart-data');
        
        // Update Team Stats
        Route::post('/team/{id}/update', [ReportController::class, 'updateTeamStats'])->name('team.update');
        Route::delete('/team/{id}/delete', [ReportController::class, 'deleteTeam'])->name('team.delete');
    });
});

// Regular user routes (non-admin)
Route::middleware(['auth'])->group(function () {
    // Portfolio routes
    Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');

    // Marketplace routes
    // Marketplace routes
    Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace.index');
    Route::post('/marketplace/buy', [MarketplaceController::class, 'buy'])->name('marketplace.buy');

    // Sell Shares routes
    Route::get('/sell-shares', [SellSharesController::class, 'index'])->name('sell-shares.index');
    Route::post('/sell-shares/submit', [SellSharesController::class, 'sell'])->name('sell-shares.submit');

    // Value Tracker routes
    Route::get('/value-tracker', [ValueTrackerController::class, 'index'])->name('value-tracker.index');

    // User Wallet routes - Different from admin wallet
    Route::get('/my-wallet', [WalletController::class, 'userIndex'])->name('wallet.index');
    Route::post('/wallet/connect', [WalletController::class, 'connect'])->name('wallet.connect');
    Route::post('/wallet/disconnect', [WalletController::class, 'disconnect'])->name('wallet.disconnect');

    // Transaction History routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount'])->name('notifications.unread-count');
    Route::post('/notifications/settings', [NotificationController::class, 'updateSettings'])->name('notifications.update-settings');
    Route::post('/notifications/mark-as-read/{id}', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-as-read', [NotificationController::class, 'markAllAsRead']);
    Route::post('/notifications/clear-all', [NotificationController::class, 'clearAll']);

    // User Settings routes - Different from admin settings
    Route::get('/my-settings', [SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings/update-preferences', [SettingsController::class, 'updatePreferences'])->name('settings.update-preferences');
    Route::post('/settings/update-email', [SettingsController::class, 'updateEmail'])->name('settings.update-email');
    Route::post('/settings/update-phone', [SettingsController::class, 'updatePhone'])->name('settings.update-phone');
    Route::get('/settings/sessions', [SettingsController::class, 'getSessions'])->name('settings.sessions');
    Route::delete('/settings/sessions/{id}', [SettingsController::class, 'revokeSession'])->name('settings.revoke-session');
    Route::get('/settings/kyc-document', [SettingsController::class, 'getKycDocument'])->name('settings.kyc-document');
    Route::post('/settings/regenerate-recovery-codes', [SettingsController::class, 'regenerateRecoveryCodes'])->name('settings.regenerate-recovery-codes');

    // KYC Routes
    Route::get('/kyc', [\App\Http\Controllers\KycController::class, 'index'])->name('kyc.index');
    Route::post('/kyc', [\App\Http\Controllers\KycController::class, 'store'])->name('kyc.store');

    // 2FA Routes
    Route::get('/two-factor/setup', [\App\Http\Controllers\TwoFactorController::class, 'setup'])->name('two-factor.setup');
    Route::post('/two-factor/enable-otp', [\App\Http\Controllers\TwoFactorController::class, 'enableOtp'])->name('two-factor.enable-otp');
    Route::post('/two-factor/verify-otp', [\App\Http\Controllers\TwoFactorController::class, 'verifyOtp'])->name('two-factor.verify-otp');
    Route::post('/two-factor/disable', [\App\Http\Controllers\TwoFactorController::class, 'disable'])->name('two-factor.disable');
});

// 2FA Challenge (guest route - during login)
Route::middleware(['guest'])->group(function () {
    Route::get('/two-factor/challenge', [\App\Http\Controllers\TwoFactorController::class, 'challenge'])->name('two-factor.challenge')->withoutMiddleware(['guest']);
    Route::post('/two-factor/verify-challenge', [\App\Http\Controllers\TwoFactorController::class, 'verifyChallengeCode'])->name('two-factor.verify-challenge')->withoutMiddleware(['guest']);
});

require __DIR__.'/auth.php';
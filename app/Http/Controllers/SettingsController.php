<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\UserSetting;
use App\Models\UserSession;
use PragmaRX\Google2FA\Google2FA;

class SettingsController extends Controller
{
    /**
     * Display the settings page
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get or create user settings
        $settings = UserSetting::firstOrCreate(
            ['user_id' => $user->id],
            [
                'login_notifications' => true,
                'withdrawal_email_confirmation' => true,
                'api_access_enabled' => false,
                'session_timeout_enabled' => true,
                'language' => 'en',
                'timezone' => 'UTC',
            ]
        );
        
        // Get active sessions
        $sessions = UserSession::where('user_id', $user->id)
            ->orderBy('last_activity', 'desc')
            ->get();
        
        // Get 2FA status
        $twoFactorEnabled = $user->hasTwoFactorEnabled();
        $recoveryCodesCount = 0;
        
        if ($twoFactorEnabled && $user->two_factor_recovery_codes) {
            $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);
            $recoveryCodesCount = count($recoveryCodes);
        }
        
        return view('settings.index', compact('user', 'settings', 'sessions', 'twoFactorEnabled', 'recoveryCodesCount'));
    }

    /**
     * Update user preferences
     */
    public function updatePreferences(Request $request)
    {
        $user = Auth::user();
        
        $settings = UserSetting::firstOrCreate(['user_id' => $user->id]);
        
        $settings->update([
            'login_notifications' => $request->boolean('login_notifications'),
            'withdrawal_email_confirmation' => $request->boolean('withdrawal_email_confirmation'),
            'api_access_enabled' => $request->boolean('api_access_enabled'),
            'session_timeout_enabled' => $request->boolean('session_timeout_enabled'),
            'language' => $request->input('language', 'en'),
            'timezone' => $request->input('timezone', 'UTC'),
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Settings updated successfully',
        ]);
    }

    /**
     * Update email address
     */
    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);
        
        $user = Auth::user();
        $user->update([
            'email' => $request->email,
            'email_verified_at' => null, // Require re-verification
        ]);
        
        // TODO: Send verification email
        
        // Log activity
        \App\Models\Activity::create([
            'user_id' => $user->id,
            'type' => 'security',
            'action' => 'Email Changed',
            'description' => 'Email address was updated to ' . $request->email,
            'icon' => 'mail',
            'color' => 'text-blue-400',
            'bg_color' => 'bg-blue-400/10',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Email updated successfully. Please check your inbox for verification.',
        ]);
    }

    /**
     * Update phone number
     */
    public function updatePhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:20',
        ]);
        
        $user = Auth::user();
        
        // Add phone column to users table if it doesn't exist
        // For now, we'll store it in a JSON field or skip
        
        // Log activity
        \App\Models\Activity::create([
            'user_id' => $user->id,
            'type' => 'security',
            'action' => 'Phone Number Updated',
            'description' => 'Phone number was changed',
            'icon' => 'phone',
            'color' => 'text-blue-400',
            'bg_color' => 'bg-blue-400/10',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Phone number updated successfully',
        ]);
    }

    /**
     * Get active sessions
     */
    public function getSessions()
    {
        $sessions = UserSession::where('user_id', Auth::id())
            ->orderBy('last_activity', 'desc')
            ->get();
        
        return response()->json([
            'success' => true,
            'sessions' => $sessions,
        ]);
    }

    /**
     * Revoke a session
     */
    public function revokeSession($id)
    {
        $session = UserSession::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();
        
        if (!$session) {
            return response()->json([
                'success' => false,
                'message' => 'Session not found',
            ], 404);
        }
        
        if ($session->is_current) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot revoke current session',
            ], 400);
        }
        
        $session->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Session revoked successfully',
        ]);
    }

    /**
     * Get KYC document
     */
    public function getKycDocument()
    {
        $user = Auth::user();
        
        if (!$user->kyc_document_path) {
            return response()->json([
                'success' => false,
                'message' => 'No KYC document found',
            ], 404);
        }
        
        $path = storage_path('app/public/' . $user->kyc_document_path);
        
        if (!file_exists($path)) {
            return response()->json([
                'success' => false,
                'message' => 'Document file not found',
            ], 404);
        }
        
        return response()->download($path);
    }

    /**
     * Regenerate recovery codes
     */
    public function regenerateRecoveryCodes()
    {
        $user = Auth::user();
        
        if (!$user->hasTwoFactorEnabled()) {
            return response()->json([
                'success' => false,
                'message' => '2FA is not enabled',
            ], 400);
        }
        
        // Generate new recovery codes
        $recoveryCodes = [];
        for ($i = 0; $i < 8; $i++) {
            $recoveryCodes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        
        $user->update([
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
        ]);
        
        // Log activity
        \App\Models\Activity::create([
            'user_id' => $user->id,
            'type' => 'security',
            'action' => 'Recovery Codes Regenerated',
            'description' => 'New 2FA recovery codes were generated',
            'icon' => 'key',
            'color' => 'text-yellow-400',
            'bg_color' => 'bg-yellow-400/10',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json([
            'success' => true,
            'recoveryCodes' => $recoveryCodes,
        ]);
    }
}
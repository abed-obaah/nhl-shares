<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PragmaRX\Google2FA\Google2FA;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TwoFactorController extends Controller
{
    /**
     * Show the 2FA setup page
     */
    public function setup()
    {
        $user = Auth::user();
        
        return view('two-factor.setup', [
            'user' => $user,
            'hasTwoFactor' => $user->hasTwoFactorEnabled(),
            'twoFactorType' => $user->two_factor_type ?? 'none',
        ]);
    }

    /**
     * Generate OTP secret and QR code
     */
    public function enableOtp(Request $request)
    {
        $user = Auth::user();
        $google2fa = new Google2FA();
        
        // Generate a secret key
        $secret = $google2fa->generateSecretKey();
        
        // Store temporarily in session (not confirmed yet)
        session(['2fa_temp_secret' => $secret]);
        
        // Generate QR Code URL
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );
        
        // Generate QR Code SVG
        $renderer = new ImageRenderer(
            new RendererStyle(200),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCodeSvg = $writer->writeString($qrCodeUrl);
        
        return response()->json([
            'success' => true,
            'secret' => $secret,
            'qrCode' => base64_encode($qrCodeSvg),
        ]);
    }

    /**
     * Verify OTP code and enable 2FA
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);
        
        $user = Auth::user();
        $google2fa = new Google2FA();
        $secret = session('2fa_temp_secret');
        
        if (!$secret) {
            return response()->json([
                'success' => false,
                'message' => 'No secret found. Please start the setup process again.',
            ], 400);
        }
        
        // Verify the code
        $valid = $google2fa->verifyKey($secret, $request->code);
        
        if (!$valid) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid code. Please try again.',
            ], 400);
        }
        
        // Generate recovery codes
        $recoveryCodes = [];
        for ($i = 0; $i < 8; $i++) {
            $recoveryCodes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        
        // Save to database
        $user->update([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            'two_factor_confirmed_at' => now(),
            'two_factor_type' => 'otp',
        ]);
        
        // Clear session
        session()->forget('2fa_temp_secret');
        
        // Log activity
        \App\Models\Activity::create([
            'user_id' => $user->id,
            'type' => 'security',
            'action' => '2FA Enabled',
            'description' => 'Two-factor authentication was enabled using OTP.',
            'icon' => 'shield-check',
            'color' => 'text-green-400',
            'bg_color' => 'bg-green-400/10',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json([
            'success' => true,
            'message' => '2FA has been enabled successfully!',
            'recoveryCodes' => $recoveryCodes,
        ]);
    }

    /**
     * Disable 2FA
     */
    public function disable(Request $request)
    {
        $user = Auth::user();
        
        $user->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
            'two_factor_type' => 'none',
        ]);
        
        // Log activity
        \App\Models\Activity::create([
            'user_id' => $user->id,
            'type' => 'security',
            'action' => '2FA Disabled',
            'description' => 'Two-factor authentication was disabled.',
            'icon' => 'shield-alert',
            'color' => 'text-red-400',
            'bg_color' => 'bg-red-400/10',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);

        return redirect()->route('two-factor.setup')->with('success', '2FA has been disabled.');
    }

    /**
     * Register a passkey (WebAuthn)
     */
    public function registerPasskey(Request $request)
    {
        // TODO: Implement WebAuthn registration
        // This requires a JavaScript library on the frontend (like @simplewebauthn/browser)
        // and backend verification
        
        return response()->json([
            'success' => false,
            'message' => 'Passkey registration is not yet implemented. Coming soon!',
        ]);
    }

    /**
     * Show 2FA challenge page during login
     */
    public function challenge()
    {
        // Check if there's a pending 2FA user
        if (!session()->has('2fa_user_id')) {
            return redirect()->route('login');
        }
        
        return view('two-factor.challenge');
    }

    /**
     * Verify 2FA code during login
     */
    public function verifyChallengeCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ]);
        
        $userId = session('2fa_user_id');
        
        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Session expired. Please login again.',
            ], 400);
        }
        
        $user = \App\Models\User::find($userId);
        
        if (!$user || !$user->hasTwoFactorEnabled()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid session.',
            ], 400);
        }
        
        $google2fa = new Google2FA();
        $secret = decrypt($user->two_factor_secret);
        
        // Check if it's a recovery code
        $recoveryCodes = json_decode(decrypt($user->two_factor_recovery_codes), true);
        $isRecoveryCode = in_array(strtoupper($request->code), $recoveryCodes);
        
        if ($isRecoveryCode) {
            // Remove used recovery code
            $recoveryCodes = array_values(array_diff($recoveryCodes, [strtoupper($request->code)]));
            $user->update([
                'two_factor_recovery_codes' => encrypt(json_encode($recoveryCodes)),
            ]);
            
            $valid = true;
        } else {
            // Verify OTP code
            $valid = $google2fa->verifyKey($secret, $request->code);
        }
        
        if (!$valid) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid code. Please try again.',
            ], 400);
        }
        
        // Login the user
        Auth::login($user);
        session()->forget('2fa_user_id');
        session()->regenerate();
        
        // Log activity
        \App\Models\Activity::create([
            'user_id' => $user->id,
            'type' => 'security',
            'action' => 'Login with 2FA',
            'description' => 'Successfully logged in with two-factor authentication.',
            'icon' => 'shield-check',
            'color' => 'text-green-400',
            'bg_color' => 'bg-green-400/10',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent()
        ]);
        
        return response()->json([
            'success' => true,
            'redirect' => route('dashboard'),
        ]);
    }
}

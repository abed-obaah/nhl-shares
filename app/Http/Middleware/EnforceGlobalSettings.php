<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforceGlobalSettings
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Skip for guests or admins
        if (!$user || $user->role === 'admin') {
            return $next($request);
        }

        // Exempt routes to avoid redirect loops
        $exemptRoutes = [
            'verification.notice',
            'verification.verify',
            'verification.send',
            'logout',
            'kyc.index',
            'kyc.store',
        ];

        if ($request->routeIs($exemptRoutes)) {
            return $next($request);
        }

        // 1. Check Email Verification
        if (setting('auth_email_verification', true) && !$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        // 2. Check KYC Verification
        if (setting('auth_kyc_verification', false) && ($user->kyc_status !== 'approved')) {
            return redirect()->route('kyc.index');
        }

        return $next($request);
    }
}

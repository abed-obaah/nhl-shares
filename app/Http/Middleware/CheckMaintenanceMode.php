<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (setting('maintenance_mode') == '1') {
            // Allow admins to skip maintenance mode
            if (auth()->check() && auth()->user()->role === 'admin') {
                return $next($request);
            }

            // Also allow access to the maintenance page itself (if we had one) or just return a response
            // For now, let's just abort with the maintenance message
            abort(503, setting('maintenance_message') ?: 'The platform is currently undergoing maintenance.');
        }

        return $next($request);
    }
}

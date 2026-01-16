<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Activity;

class LogUserLogin
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Login $event): void
    {
        $user = $event->user;
        
        Activity::create([
            'user_id' => $user->id,
            'type' => 'security',
            'action' => 'Login Successful',
            'description' => 'Logged in from device',
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'icon' => 'shield-check',
            'color' => 'text-blue-400',
            'bg_color' => 'bg-blue-400/10'
        ]);
    }
}

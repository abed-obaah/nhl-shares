<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Pagination\Paginator::useTailwind();

        // Global Setting Overrides
        if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
            config([
                'app.name' => setting('platform_name', config('app.name')),
                'app.url' => setting('platform_url', config('app.url')),
                'mail.from.address' => setting('platform_support_email', config('mail.from.address')),
                'app.timezone' => setting('platform_timezone', config('app.timezone')),
            ]);
            
            date_default_timezone_set(config('app.timezone'));
        }
        // Share recent broadcasts with all views for the notification dropdown
        \Illuminate\Support\Facades\View::composer('layouts.admin', function ($view) {
            if (\Illuminate\Support\Facades\Schema::hasTable('broadcasts')) {
                $user = auth()->user();
                if ($user) {
                    $lastReadAt = $user->last_read_broadcasts_at;
                    
                    // Targeted for admins or this specific user
                    $query = \App\Models\Broadcast::where(function($q) use ($user) {
                        $q->where('recipients_type', 'all')
                          ->orWhere('recipients_type', 'admins')
                          ->orWhere('user_id', $user->id);
                    })->where('status', 'sent');

                    $recentBroadcasts = (clone $query)->latest()->take(3)->get();
                    
                    $notificationCount = (clone $query)->where(function($q) use ($lastReadAt) {
                        if ($lastReadAt) {
                            $q->where('created_at', '>', $lastReadAt);
                        }
                    })->count();

                    $view->with([
                        'recentBroadcasts' => $recentBroadcasts,
                        'notificationCount' => $notificationCount
                    ]);
                }
            }
        });

        // Share notifications with user dashboard
        \Illuminate\Support\Facades\View::composer('layouts.dashboard', function ($view) {
            if (\Illuminate\Support\Facades\Schema::hasTable('broadcasts')) {
                $user = auth()->user();
                if ($user) {
                    $lastReadAt = $user->last_read_broadcasts_at;
                    
                    // Get broadcasts targeted at this user
                    $query = \App\Models\Broadcast::where(function($q) use ($user) {
                        $q->where('recipients_type', 'all');
                        if ($user->email_verified_at) {
                            $q->orWhere('recipients_type', 'verified');
                        }
                        if ($user->role === 'admin') {
                            $q->orWhere('recipients_type', 'admins');
                        }
                        $q->orWhere('user_id', $user->id); // Added for targeted notifications
                    })->where('status', 'sent');

                    $recentNotifications = (clone $query)->latest()->take(5)->get();
                    
                    $notificationCount = (clone $query)->where(function($q) use ($lastReadAt) {
                        if ($lastReadAt) {
                            $q->where('created_at', '>', $lastReadAt);
                        }
                    })->count();

                    $view->with([
                        'recentNotifications' => $recentNotifications,
                        'notificationCount' => $notificationCount
                    ]);
                }
            }
        });
    }
}

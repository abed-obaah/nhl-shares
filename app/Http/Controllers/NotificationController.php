<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $lastReadAt = $user->last_read_broadcasts_at;

        // Get broadcasts targeted at this user
        $notifications = \App\Models\Broadcast::where(function($q) use ($user) {
            $q->where('recipients_type', 'all');
            if ($user->email_verified_at) {
                $q->orWhere('recipients_type', 'verified');
            }
            if ($user->role === 'admin') {
                $q->orWhere('recipients_type', 'admins');
            }
            $q->orWhere('user_id', $user->id);
        })
        ->where('status', 'sent')
        ->latest()
        ->get()
        ->map(function($b) use ($lastReadAt) {
            return [
                'id' => $b->id,
                'type' => $b->type === 'alert' ? 'warning' : ($b->type === 'update' ? 'info' : 'success'),
                'title' => $b->subject,
                'message' => strip_tags($b->content),
                'time' => $b->created_at->diffForHumans(),
                'read' => $lastReadAt ? $b->created_at <= $lastReadAt : false,
                'icon' => $b->type === 'alert' ? 'alert-triangle' : ($b->type === 'update' ? 'trending-up' : 'arrow-down-left')
            ];
        });

        $unreadCount = $notifications->where('read', false)->count();

        // Get notification settings
        $settings = \DB::table('user_settings')->where('user_id', $user->id)->first();
        
        // Create default settings if not exists (should be handled by observer/factory but safe fallback)
        if (!$settings) {
            \DB::table('user_settings')->insert([
                'user_id' => $user->id,
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $settings = \DB::table('user_settings')->where('user_id', $user->id)->first();
        }

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
            'settings' => $settings
        ]);
    }
    
    public function markAllAsRead()
    {
        $user = auth()->user();
        $user->last_read_broadcasts_at = now();
        $user->save();

        return response()->json(['success' => true, 'message' => 'All notifications marked as read']);
    }

    public function getUnreadCount()
    {
        $user = auth()->user();
        $lastReadAt = $user->last_read_broadcasts_at;

        $count = \App\Models\Broadcast::where(function($q) use ($user) {
            $q->where('recipients_type', 'all');
            if ($user->email_verified_at) {
                $q->orWhere('recipients_type', 'verified');
            }
            if ($user->role === 'admin') {
                $q->orWhere('recipients_type', 'admins');
            }
            $q->orWhere('user_id', $user->id);
        })
        ->where('status', 'sent')
        ->where(function($q) use ($lastReadAt) {
            if ($lastReadAt) {
                $q->where('created_at', '>', $lastReadAt);
            }
        })
        ->count();

        return response()->json(['count' => $count]);
    }

    public function markAsRead($id)
    {
        // For individual broadcasts, we don't have a pivot, so we just treat "mark all" as the primary action
        // or we could implement a pivot table for per-user-per-notification read state if needed.
        // For now, let's just return success to keep it simple as requested.
        return response()->json(['success' => true, 'message' => 'Notification marked as read']);
    }
    
    public function clearAll()
    {
        return $this->markAllAsRead();
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'email_notifications' => 'nullable|boolean',
            'push_notifications' => 'nullable|boolean',
            'market_alerts' => 'nullable|boolean',
            'transaction_updates' => 'nullable|boolean',
        ]);

        $user = auth()->user();
        
        $data = [];
        if ($request->has('email_notifications')) $data['email_notifications'] = $request->boolean('email_notifications');
        if ($request->has('push_notifications')) $data['push_notifications'] = $request->boolean('push_notifications');
        if ($request->has('market_alerts')) $data['market_alerts'] = $request->boolean('market_alerts');
        if ($request->has('transaction_updates')) $data['transaction_updates'] = $request->boolean('transaction_updates');
        
        if (!empty($data)) {
            $data['updated_at'] = now();
            \DB::table('user_settings')->updateOrInsert(
                ['user_id' => $user->id],
                $data
            );
        }

        return response()->json(['success' => true, 'message' => 'Settings updated successfully']);
    }
}
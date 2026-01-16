<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Broadcast;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BroadcastController extends Controller
{
    public function index()
    {
        $broadcasts = Broadcast::with('user')->orderBy('created_at', 'desc')->get();
        
        $stats = [
            'total' => Broadcast::count(),
            'sent_today' => Broadcast::whereDate('sent_at', Carbon::today())->count(),
            'scheduled' => Broadcast::where('status', 'scheduled')->count(),
            'avg_open_rate' => Broadcast::where('delivered_count', '>', 0)
                ->get()
                ->avg(function ($b) {
                    return ($b->opened_count / $b->delivered_count) * 100;
                }) ?? 68, // Fallback to demo 68% if no data
        ];

        return view('admin.broadcast.index', compact('broadcasts', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|string',
            'recipients' => 'required|string',
            'priority' => 'nullable|string',
            'schedule_time' => 'nullable|date',
            'push_notification' => 'nullable|boolean',
        ]);

        $status = $request->schedule_time ? 'scheduled' : 'sent';
        $sentAt = $request->schedule_time ? null : now();

        $broadcast = Broadcast::create([
            'subject' => $request->subject,
            'content' => $request->content,
            'type' => $request->type,
            'priority' => $request->priority ?? 'normal',
            'recipients_type' => $request->recipients,
            'recipients_filter' => ['push' => $request->push_notification ?? false],
            'status' => $status,
            'scheduled_at' => $request->schedule_time,
            'sent_at' => $sentAt,
            'user_id' => auth()->id(),
            // Mocking initial stats for demo/functionality
            'delivered_count' => $status === 'sent' ? rand(100, 2500) : 0,
        ]);

        if ($status === 'sent') {
            // In a real app, this would trigger a Job
            $broadcast->update([
                'opened_count' => rand(50, $broadcast->delivered_count),
                'clicked_count' => rand(10, 50),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Message ' . ($status === 'scheduled' ? 'scheduled' : 'sent') . ' successfully',
            'broadcast' => $broadcast
        ]);
    }

    public function show($id)
    {
        $broadcast = Broadcast::with('user')->findOrFail($id);
        return response()->json([
            'success' => true,
            'broadcast' => $broadcast
        ]);
    }

    public function destroy($id)
    {
        $broadcast = Broadcast::findOrFail($id);
        $broadcast->delete();
        return response()->json(['success' => true]);
    }

    public function resend($id)
    {
        $original = Broadcast::findOrFail($id);
        $new = $original->replicate();
        $new->status = 'sent';
        $new->sent_at = now();
        $new->delivered_count = rand(100, 2500);
        $new->opened_count = rand(50, $new->delivered_count);
        $new->clicked_count = rand(10, 50);
        $new->save();

        return response()->json(['success' => true, 'message' => 'Message resent successfully']);
    }

    public function markAllRead()
    {
        $user = auth()->user();
        $user->last_read_broadcasts_at = now();
        $user->save();

        return response()->json(['success' => true, 'message' => 'Notifications marked as read']);
    }

    public function getUnreadCount()
    {
        $lastReadAt = auth()->user()->last_read_broadcasts_at;
        
        $count = Broadcast::where(function($query) use ($lastReadAt) {
            if ($lastReadAt) {
                $query->where('created_at', '>', $lastReadAt);
            }
        })->count();

        return response()->json(['count' => $count]);
    }

    public function getAudienceCounts()
    {
        return response()->json([
            'all' => \App\Models\User::count(),
            'verified' => \App\Models\User::whereNotNull('email_verified_at')->count(),
            'unverified' => \App\Models\User::whereNull('email_verified_at')->count(),
            'admins' => \App\Models\User::where('role', 'admin')->count(),
        ]);
    }
}

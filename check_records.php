<?php
use App\Models\User;
use App\Models\Activity;
use App\Models\Broadcast;

$userId = 15; // User ID from logs or a known test user
$user = User::find($userId);

if (!$user) {
    echo "User $userId not found.\n";
    exit;
}

echo "Checking records for User: {$user->email} (ID: $userId)\n";
echo "----------------------------------------------------\n";

echo "Activities:\n";
$activities = Activity::where('user_id', $userId)->latest()->get();
if ($activities->isEmpty()) {
    echo "No activities found.\n";
} else {
    foreach ($activities as $a) {
        echo "[{$a->created_at}] Type: {$a->type}, Action: {$a->action}, Icon: {$a->icon}\n";
    }
}

echo "\nBroadcasts (Notifications):\n";
$broadcasts = Broadcast::where('user_id', $userId)->orWhere('recipients_type', 'all')->latest()->get();
if ($broadcasts->isEmpty()) {
    echo "No broadcasts found.\n";
} else {
    foreach ($broadcasts as $b) {
        echo "[{$b->created_at}] Type: {$b->type}, Subject: {$b->subject}, RecipientType: {$b->recipients_type}, Status: {$b->status}\n";
    }
}

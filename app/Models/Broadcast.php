<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Broadcast extends Model
{
    use HasFactory;

    protected $fillable = [
        'subject',
        'content',
        'type',
        'priority',
        'recipients_type',
        'recipients_filter',
        'status',
        'scheduled_at',
        'sent_at',
        'delivered_count',
        'opened_count',
        'clicked_count',
        'bounced_count',
        'user_id',
    ];

    protected $casts = [
        'recipients_filter' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

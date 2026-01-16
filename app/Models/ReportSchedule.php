<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReportSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'frequency',
        'format',
        'parameters',
        'recipients',
        'is_active',
        'last_run_at',
        'next_run_at',
        'user_id'
    ];

    protected $casts = [
        'parameters' => 'array',
        'recipients' => 'array',
        'is_active' => 'boolean',
        'last_run_at' => 'datetime',
        'next_run_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function calculateNextRunDate()
    {
        $now = now();
        
        return match($this->frequency) {
            'daily' => $now->addDay()->startOfDay(),
            'weekly' => $now->addWeek()->startOfDay(),
            'monthly' => $now->addMonth()->startOfDay(),
            default => $now->addDay()->startOfDay(),
        };
    }
}
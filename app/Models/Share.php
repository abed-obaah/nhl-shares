<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Share extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'share_id',
        'team_code',
        'team_name',
        'user_id',
        'value',
        'status',
        'notes',
        'purchase_date',
        'expiration_date',
        'metadata',
        'images',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'purchase_date' => 'datetime',
        'expiration_date' => 'datetime',
        'metadata' => 'array',
        'images' => 'array',
    ];

    /**
     * Get the team the share belongs to.
     */
    public function team()
    {
        return $this->belongsTo(Team::class, 'team_code', 'code');
    }

    /**
     * Get the user that owns the share.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a new share ID.
     */
    public static function generateShareId()
    {
        $year = date('Y');
        $latest = self::where('share_id', 'like', "SH-{$year}-%")
            ->orderBy('share_id', 'desc')
            ->first();
        
        if ($latest) {
            $lastNumber = (int) substr($latest->share_id, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        return "SH-{$year}-{$newNumber}";
    }

    /**
     * Get the status badge color.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'green',
            'pending' => 'yellow',
            'frozen' => 'red',
            default => 'gray'
        };
    }

    /**
     * Get the formatted value.
     */
    public function getFormattedValueAttribute()
    {
        return '$' . number_format($this->value, 2);
    }

    /**
     * Scope for active shares.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for pending shares.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for frozen shares.
     */
    public function scopeFrozen($query)
    {
        return $query->where('status', 'frozen');
    }

    /**
     * Scope for team shares.
     */
    public function scopeForTeam($query, $teamCode)
    {
        return $query->where('team_code', $teamCode);
    }
}
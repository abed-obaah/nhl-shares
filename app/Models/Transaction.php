<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'admin_id',
        'transaction_id',
        'type',
        'amount',
        'fee',
        'net_amount',
        'currency',
        'description',
        'metadata',
        'status',
        'related_user_id'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'metadata' => 'array',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->transaction_id)) {
                $transaction->transaction_id = 'TX-' . date('Ymd') . '-' . strtoupper(uniqid());
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function relatedUser()
    {
        return $this->belongsTo(User::class, 'related_user_id');
    }

    // Scope for withdrawals
    public function scopeWithdrawals($query)
    {
        return $query->where('type', 'withdrawal');
    }

    // Scope for deposits
    public function scopeDeposits($query)
    {
        return $query->where('type', 'deposit');
    }

    // Scope for pending transactions
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    // Get formatted amount with sign
    public function getFormattedAmountAttribute()
    {
        $sign = in_array($this->type, ['deposit', 'bonus', 'refund']) ? '+' : '-';
        return $sign . '$' . number_format($this->amount, 2);
    }

    // Get status badge class
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'pending' => 'bg-yellow-500/20 text-yellow-300',
            'completed' => 'bg-green-500/20 text-green-300',
            'failed' => 'bg-red-500/20 text-red-300',
            'cancelled' => 'bg-gray-500/20 text-gray-300',
            'rejected' => 'bg-red-500/20 text-red-300',
        ];
        
        return $classes[$this->status] ?? 'bg-gray-500/20 text-gray-300';
    }

    // Get type badge class
    public function getTypeBadgeClassAttribute()
    {
        $classes = [
            'deposit' => 'bg-green-500/10 text-green-400',
            'withdrawal' => 'bg-red-500/10 text-red-400',
            'transfer' => 'bg-blue-500/10 text-blue-400',
            'fee' => 'bg-yellow-500/10 text-yellow-400',
            'refund' => 'bg-purple-500/10 text-purple-400',
            'bonus' => 'bg-pink-500/10 text-pink-400',
        ];
        
        return $classes[$this->type] ?? 'bg-gray-500/10 text-gray-400';
    }

    // Add to your existing Transaction model
public function scopeRecent($query)
{
    return $query->orderBy('created_at', 'desc');
}
}
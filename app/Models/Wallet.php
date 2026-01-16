<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'available_balance',
        'escrow_balance',
        'currency',
        'status'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'available_balance' => 'decimal:2',
        'escrow_balance' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id', 'user_id');
    }

    // Get pending withdrawals
    public function pendingWithdrawals()
    {
        return $this->transactions()
            ->where('type', 'withdrawal')
            ->where('status', 'pending');
    }

    // Check if user has sufficient balance
    public function hasSufficientBalance($amount): bool
    {
        return $this->available_balance >= $amount;
    }
}
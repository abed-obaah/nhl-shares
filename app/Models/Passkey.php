<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Passkey extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'credential_id',
        'public_key',
        'counter',
        'user_agent',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

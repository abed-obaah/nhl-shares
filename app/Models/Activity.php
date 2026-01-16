<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'action',
        'description',
        'ip_address',
        'user_agent',
        'icon',
        'color',
        'bg_color',
        'amount_display',
        'amount_sub_display'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

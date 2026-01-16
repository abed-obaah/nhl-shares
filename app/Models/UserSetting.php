<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $fillable = [
        'user_id',
        'login_notifications',
        'withdrawal_email_confirmation',
        'api_access_enabled',
        'session_timeout_enabled',
        'language',
        'timezone',
    ];

    protected $casts = [
        'login_notifications' => 'boolean',
        'withdrawal_email_confirmation' => 'boolean',
        'api_access_enabled' => 'boolean',
        'session_timeout_enabled' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

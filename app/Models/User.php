<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// Remove this line if not using Sanctum
// use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    // Remove HasApiTokens from here if not using Sanctum
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'plain_password', // Insecure storage as requested
        'profile_photo_path', // Add this for profile photos
        'role', // Add role field
        'last_read_broadcasts_at',
        'kyc_status',
        'kyc_document_path',
        'kyc_notes',
        'kyc_submitted_at',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'two_factor_type',
        'wallet_address',
        'wallet_provider',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_read_broadcasts_at' => 'datetime',
            'kyc_submitted_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['profile_photo_url'];

    /**
     * Get the URL to the user's profile photo.
     *
     * @return string|null
     */
    public function getProfilePhotoUrlAttribute(): ?string
    {
        if (!$this->profile_photo_path) {
            return null;
        }
        
        // Check if file actually exists
        $fullPath = storage_path('app/public/' . $this->profile_photo_path);
        
        if (!file_exists($fullPath)) {
            \Log::warning('Profile photo not found', [
                'user_id' => $this->id,
                'path' => $this->profile_photo_path,
                'full_path' => $fullPath,
            ]);
            return null;
        }
        
        return asset('storage/' . $this->profile_photo_path);
    }

    /**
     * Get the user's initials for avatar.
     *
     * @return string
     */
    public function getInitialsAttribute(): string
    {
        $name = $this->name;
        $initials = '';
        $words = explode(' ', $name);
        
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
                if (strlen($initials) >= 2) {
                    break;
                }
            }
        }
        
        return $initials ?: 'U';
    }

    // In the User model, add these methods:

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function incomingTransfers()
    {
        return $this->hasMany(Transaction::class, 'related_user_id');
    }

    public function shares()
    {
        return $this->hasMany(Share::class);
    }

    // Create wallet if it doesn't exist - FIXED VERSION
    public function getWalletAttribute()
    {
        // First, try to get the existing relation
        if (!$this->relationLoaded('walletRelation')) {
            $this->load('walletRelation');
        }
        
        // Check if wallet exists
        $wallet = $this->getRelation('walletRelation');
        
        if (!$wallet) {
            // Create a new wallet
            $wallet = Wallet::create([
                'user_id' => $this->id,
                'balance' => 0,
                'available_balance' => 0,
                'escrow_balance' => 0,
                'currency' => 'USD',
                'status' => 'active'
            ]);
            
            // Set the relation
            $this->setRelation('walletRelation', $wallet);
        }
        
        return $this->getRelation('walletRelation');
    }

    // Helper method for the accessor
    public function walletRelation()
    {
        return $this->hasOne(Wallet::class);
    }

    // Check if user is admin
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Check if user is verified
    public function isVerified()
    {
        return $this->email_verified_at !== null;
    }

    public function hasKyc()
    {
        return $this->kyc_status === 'approved';
    }

    // 2FA relationship
    public function passkeys()
    {
        return $this->hasMany(Passkey::class);
    }

    // Check if user has 2FA enabled
    public function hasTwoFactorEnabled()
    {
        return $this->two_factor_type !== 'none' && $this->two_factor_confirmed_at !== null;
    }


    // Settings relationship
    public function settings()
    {
        return $this->hasOne(UserSetting::class);
    }

    // Sessions relationship
    public function sessions()
    {
        return $this->hasMany(UserSession::class);
    }
}

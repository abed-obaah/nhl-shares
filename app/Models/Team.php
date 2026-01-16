<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'city', // Make sure this is included
        'league',
        'description',
        'current_value',
        'total_shares',
        'active_owners',
        'avg_share_value',
        'growth_30d',
        'performance_score'
    ];

    protected $casts = [
        'current_value' => 'decimal:2',
    ];

    public function shares()
    {
        return $this->hasMany(Share::class, 'team_code', 'code');
    }
}
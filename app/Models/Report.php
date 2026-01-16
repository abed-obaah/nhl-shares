<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'format',
        'parameters',
        'status',
        'file_path',
        'user_id',
        'generated_at'
    ];

    protected $casts = [
        'parameters' => 'array',
        'generated_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function data()
    {
        return $this->hasMany(ReportData::class);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'completed' => 'green',
            'processing' => 'blue',
            'failed' => 'red',
            default => 'yellow',
        };
    }

    public function getFormattedSizeAttribute()
    {
        if (!$this->file_path) return 'N/A';
        
        $size = filesize(storage_path('app/' . $this->file_path));
        
        if ($size < 1024) {
            return $size . ' B';
        } elseif ($size < 1048576) {
            return round($size / 1024, 2) . ' KB';
        } else {
            return round($size / 1048576, 2) . ' MB';
        }
    }
}
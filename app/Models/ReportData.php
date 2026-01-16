<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReportData extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'metric',
        'value',
        'date',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'date' => 'date'
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
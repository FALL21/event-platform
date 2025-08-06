<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AnalyticsSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_type',
        'daily_count',
        'date',
    ];

    protected $casts = [
        'date' => 'date',
    ];
}

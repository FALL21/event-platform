<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'payload',
        'event_timestamp',
    ];

    protected $casts = [
        'payload' => 'array',
        'event_timestamp' => 'datetime',
    ];
}

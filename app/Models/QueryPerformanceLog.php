<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QueryPerformanceLog extends Model
{
    protected $fillable = [
        'query_name',
        'average_ms',
        'minimum_ms',
        'maximum_ms',
        'total_ms',
        'target_ms',
        'passed',
        'connection',
        'meta',
    ];

    protected $casts = [
        'average_ms' => 'float',
        'minimum_ms' => 'float',
        'maximum_ms' => 'float',
        'total_ms' => 'float',
        'target_ms' => 'float',
        'passed' => 'boolean',
        'meta' => 'array',
    ];
}

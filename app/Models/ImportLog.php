<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImportLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'filename',
        'disk',
        'path',
        'status',
        'duplicate_strategy',
        'rows_processed',
        'rows_succeeded',
        'rows_failed',
        'failure_report',
        'meta',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'failure_report' => 'array',
        'meta' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

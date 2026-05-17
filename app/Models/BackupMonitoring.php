<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupMonitoring extends Model
{
    use HasFactory;

    protected $table = 'backup_monitoring';

    protected $fillable = [
        'status',
        'backup_type',
        'storage_disk',
        'file_path',
        'file_size',
        'summary',
        'meta',
        'started_at',
        'completed_at',
        'verified_at',
    ];

    protected $casts = [
        'meta' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'verified_at' => 'datetime',
    ];
}

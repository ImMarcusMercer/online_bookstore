<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiRateLimitHit extends Model
{
    use HasFactory;

    protected $table = 'api_rate_limits';

    protected $fillable = [
        'user_id',
        'tier',
        'ip_address',
        'route',
        'method',
        'limit_key',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

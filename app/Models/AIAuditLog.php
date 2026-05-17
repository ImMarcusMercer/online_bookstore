<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AIAuditLog extends Model
{
    use HasFactory;

    protected $table = 'ai_audit_logs';

    protected $fillable = [
        'user_id',
        'ai_conversation_id',
        'feature',
        'event',
        'provider',
        'input_hash',
        'output_hash',
        'confidence',
        'status',
        'metadata',
    ];

    protected $casts = [
        'confidence' => 'decimal:4',
        'metadata' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(AIConversation::class, 'ai_conversation_id');
    }
}

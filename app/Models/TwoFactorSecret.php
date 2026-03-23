<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TwoFactorSecret extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'enabled',
        'otp_code',
        'otp_expires_at',
        'recovery_codes',
        'last_challenged_at',
    ];

    protected function casts(): array
    {
        return [
            'enabled' => 'boolean',
            'otp_expires_at' => 'datetime',
            'recovery_codes' => 'array',
            'last_challenged_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function makeRecoveryCodes(int $count = 8): array
    {
        $codes = [];

        for ($i = 0; $i < $count; $i++) {
            $codes[] = Str::upper(Str::random(4).'-'.Str::random(4));
        }

        return $codes;
    }

    public function consumeRecoveryCode(string $code): bool
    {
        $codes = collect($this->recovery_codes ?? []);
        $match = $codes->search(fn ($item) => hash_equals((string) $item, strtoupper(trim($code))));

        if ($match === false) {
            return false;
        }

        $updatedCodes = $codes->except($match)->values()->all();
        $this->update(['recovery_codes' => $updatedCodes]);

        return true;
    }
}

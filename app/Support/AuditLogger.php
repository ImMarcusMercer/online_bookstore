<?php

namespace App\Support;

use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\CriticalSecurityEventNotification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AuditLogger
{
    public static function forModel(Model $model, string $event, array $oldValues = [], array $newValues = [], array $metadata = []): ?AuditLog
    {
        return self::store([
            'event' => $event,
            'auditable_type' => $model::class,
            'auditable_id' => (string) $model->getKey(),
            'old_values' => self::sanitize($oldValues),
            'new_values' => self::sanitize($newValues),
            'metadata' => array_merge(self::requestMetadata(), $metadata),
        ]);
    }

    public static function custom(string $event, array $payload = [], ?string $auditableType = null, string|int|null $auditableId = null): ?AuditLog
    {
        return self::store([
            'event' => $event,
            'auditable_type' => $auditableType,
            'auditable_id' => $auditableId,
            'old_values' => self::sanitize(Arr::get($payload, 'old_values', [])),
            'new_values' => self::sanitize(Arr::get($payload, 'new_values', [])),
            'metadata' => array_merge(self::requestMetadata(), Arr::get($payload, 'metadata', [])),
        ]);
    }

    protected static function store(array $attributes): ?AuditLog
    {
        if (! Schema::hasTable('audit_logs')) {
            return null;
        }

        $record = new AuditLog();
        $record->fill(array_merge($attributes, [
            'uuid' => (string) Str::uuid(),
            'user_id' => Auth::id(),
            'is_archived' => false,
        ]));

        $record->checksum = self::checksum($record->old_values ?? [], $record->new_values ?? [], $record->metadata ?? [], $record->event);
        $record->save();

        if (in_array($record->event, config('audit.critical_events', []), true)) {
            foreach (User::admins()->get() as $admin) {
                $admin->notify(new CriticalSecurityEventNotification([
                    'event' => $record->event,
                    'actor' => Auth::user()?->email ?? 'system',
                    'audit_log_id' => $record->id,
                ]));
            }
        }

        return $record;
    }

    public static function checksum(array $oldValues, array $newValues, array $metadata, ?string $event = null): string
    {
        return hash('sha256', json_encode([
            'event' => $event,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'metadata' => $metadata,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    public static function sanitize(array $data): array
    {
        $excluded = config('audit.excluded_fields', ['password', 'remember_token', 'token', 'payment_details']);

        array_walk_recursive($data, function (&$value, $key) use ($excluded) {
            if (in_array($key, $excluded, true)) {
                $value = '[redacted]';
            }
        });

        foreach ($excluded as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = '[redacted]';
            }
        }

        return $data;
    }

    public static function requestMetadata(): array
    {
        if (! request()) {
            return [];
        }

        return [
            'ip_address' => request()->ip(),
            'user_agent' => (string) request()->userAgent(),
            'url' => request()->fullUrl(),
            'method' => request()->method(),
        ];
    }
}

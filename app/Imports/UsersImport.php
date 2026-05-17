<?php

namespace App\Imports;

use App\Models\ImportLog;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Validators\Failure;

class UsersImport implements OnEachRow, ShouldQueue, SkipsOnFailure, WithChunkReading, WithHeadingRow, WithValidation, WithEvents
{
    use Importable;

    public function __construct(protected ImportLog $importLog)
    {
    }

    public function onRow(Row $row): void
    {
        $data = $this->normalizeRow($row->toArray());

        User::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'role' => $data['role'] ?? 'customer',
                'subscription_tier' => $data['subscription_tier'] ?? 'standard',
                'password' => $data['password'] ?: Str::password(12),
                'is_admin' => ($data['role'] ?? 'customer') === 'admin',
            ]
        );

        $this->importLog->increment('rows_processed');
        $this->importLog->increment('rows_succeeded');
    }

    public function onFailure(Failure ...$failures): void
    {
        $rowsCounted = [];

        foreach ($failures as $failure) {
            $row = $failure->row();
            $rowsCounted[$row] = true;
            $this->appendFailure('validation', (string) $failure->attribute(), implode(' ', $failure->errors()), $row);
        }

        foreach (array_keys($rowsCounted) as $row) {
            $this->importLog->increment('rows_processed');
            $this->importLog->increment('rows_failed');
        }
    }

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function () {
                $this->importLog->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

                AuditLogger::custom('users_import_completed', [
                    'new_values' => [
                        'import_log_id' => $this->importLog->id,
                        'rows_processed' => $this->importLog->fresh()->rows_processed,
                        'rows_succeeded' => $this->importLog->fresh()->rows_succeeded,
                        'rows_failed' => $this->importLog->fresh()->rows_failed,
                    ],
                ], ImportLog::class, $this->importLog->id);
            },
            ImportFailed::class => function (ImportFailed $event) {
                $this->importLog->update([
                    'status' => 'failed',
                    'completed_at' => now(),
                    'meta' => array_merge($this->importLog->meta ?? [], ['error' => $event->getException()->getMessage()]),
                ]);
            },
        ];
    }

    public function rules(): array
    {
        return [
            '*.name' => ['required', 'string', 'max:255'],
            '*.email' => ['required', 'email', 'max:255'],
            '*.role' => ['nullable', 'in:customer,admin'],
            '*.subscription_tier' => ['nullable', 'in:standard,premium'],
            '*.password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    protected function appendFailure(string $type, string $key, string $message, ?int $row = null): void
    {
        $this->importLog->refresh();
        $failures = $this->importLog->failure_report ?? [];
        $failures[] = array_filter([
            'type' => $type,
            'key' => $key,
            'row' => $row,
            'message' => $message,
        ], fn ($value) => $value !== null);

        $this->importLog->update(['failure_report' => array_slice($failures, -500)]);
    }

    protected function normalizeRow(array $row): array
    {
        $normalized = [];

        foreach ($row as $key => $value) {
            $normalized[Str::snake((string) $key)] = is_string($value) ? trim($value) : $value;
        }

        return $normalized;
    }
}

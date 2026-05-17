<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Category;
use App\Models\ImportLog;
use App\Support\AuditLogger;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;
use Maatwebsite\Excel\Row;
use Maatwebsite\Excel\Validators\Failure;

class BooksImport implements OnEachRow, ShouldQueue, SkipsOnFailure, WithBatchInserts, WithChunkReading, WithHeadingRow, WithValidation, WithEvents
{
    use Importable;

    public function __construct(
        protected ImportLog $importLog,
        protected string $duplicateStrategy = 'skip',
    ) {
    }

    public function onRow(Row $row): void
    {
        $data = $this->normalizeRow($row->toArray());
        $isbn = $this->normalizeIsbn((string) ($data['isbn'] ?? ''));

        DB::transaction(function () use ($data, $isbn, $row) {
            $this->importLog->increment('rows_processed');

            $category = Category::query()
                ->whereRaw('LOWER(name) = ?', [Str::lower(trim((string) ($data['category'] ?? '')))])
                ->first();

            if (! $category) {
                $this->importLog->increment('rows_failed');
                $this->appendFailure('category_missing', (string) ($data['category'] ?? ''), 'Category does not exist in categories table.', $row->getIndex());
                return;
            }

            $existing = Book::where('isbn', $isbn)->first();

            if ($existing && $this->duplicateStrategy === 'skip') {
                $this->importLog->increment('rows_failed');
                $this->appendFailure('duplicate', $isbn, 'Duplicate ISBN skipped.', $row->getIndex());
                return;
            }

            $payload = [
                'category_id' => $category->id,
                'title' => trim((string) $data['title']),
                'author' => trim((string) $data['author']),
                'publisher' => trim((string) ($data['publisher'] ?? 'PageTurner Press')) ?: 'PageTurner Press',
                'isbn' => $isbn,
                'price' => (float) $data['price'],
                'format' => trim((string) ($data['format'] ?? 'paperback')) ?: 'paperback',
                'stock_quantity' => (int) ($data['stock'] ?? $data['stock_quantity'] ?? 0),
                'is_active' => filter_var($data['is_active'] ?? true, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? true,
                'description' => $data['description'] ?? null,
                'published_at' => $data['published_at'] ?? now(),
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Book::create($payload);
            }

            $this->importLog->increment('rows_succeeded');
        });
    }

    public function rules(): array
    {
        return [
            '*.isbn' => [
                'required',
                'string',
                'max:255',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (! $this->isValidIsbn((string) $value)) {
                        $fail('The '.$attribute.' field must contain a valid ISBN-10 or ISBN-13 value.');
                    }
                },
            ],
            '*.title' => ['required', 'string', 'max:255'],
            '*.author' => ['required', 'string', 'max:255'],
            '*.price' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            '*.publisher' => ['nullable', 'string', 'max:255'],
            '*.format' => ['nullable', 'string', 'max:30'],
            '*.published_at' => ['nullable', 'date'],
            '*.stock' => ['nullable', 'integer', 'min:0'],
            '*.stock_quantity' => ['nullable', 'integer', 'min:0'],
            '*.category' => ['required', 'string', 'max:255'],
            '*.description' => ['nullable', 'string'],
        ];
    }

    public function customValidationAttributes(): array
    {
        return [
            '*.isbn' => 'ISBN',
            '*.title' => 'Title',
            '*.author' => 'Author',
            '*.price' => 'Price',
            '*.publisher' => 'Publisher',
            '*.format' => 'Format',
            '*.published_at' => 'Published At',
            '*.stock' => 'Stock',
            '*.stock_quantity' => 'Stock',
            '*.category' => 'Category',
            '*.description' => 'Description',
        ];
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

    public function chunkSize(): int
    {
        return 1000;
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function registerEvents(): array
    {
        return [
            AfterImport::class => function () {
                $this->importLog->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);

                AuditLogger::custom('books_import_completed', [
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

    protected function isValidIsbn(string $value): bool
    {
        $isbn = $this->normalizeIsbn($value);

        if (preg_match('/^\d{13}$/', $isbn) === 1) {
            return true;
        }

        return preg_match('/^\d{9}[\dX]$/', $isbn) === 1;
    }

    protected function normalizeIsbn(string $value): string
    {
        return strtoupper(preg_replace('/[^0-9X]/i', '', $value) ?? '');
    }
}

<?php

namespace App\Exports;

use App\Models\AuditLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AuditLogsExport implements FromQuery, ShouldQueue, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(protected array $filters = [])
    {
    }

    public function query()
    {
        return AuditLog::query()
            ->with('user')
            ->when(($this->filters['event'] ?? null), fn ($query, $value) => $query->where('event', $value))
            ->when(($this->filters['user_id'] ?? null), fn ($query, $value) => $query->where('user_id', $value))
            ->when(($this->filters['from'] ?? null), fn ($query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when(($this->filters['to'] ?? null), fn ($query, $value) => $query->whereDate('created_at', '<=', $value))
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return ['ID', 'User', 'Event', 'Auditable Type', 'Auditable ID', 'Old Values', 'New Values', 'Checksum', 'Created At'];
    }

    public function map($log): array
    {
        return [
            $log->id,
            $log->user?->email,
            $log->event,
            $log->auditable_type,
            $log->auditable_id,
            json_encode($log->old_values, JSON_UNESCAPED_UNICODE),
            json_encode($log->new_values, JSON_UNESCAPED_UNICODE),
            $log->checksum,
            optional($log->created_at)?->toDateTimeString(),
        ];
    }
}

<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FinancialReportsExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    use Exportable;

    public function __construct(private readonly Collection $rows)
    {
    }

    public function collection(): Collection
    {
        return $this->rows->map(fn (array $row) => [
            $row['period'] ?? null,
            $row['completed_orders'] ?? 0,
            $row['gross_revenue'] ?? 0,
            $row['estimated_tax'] ?? 0,
            $row['net_revenue'] ?? 0,
        ]);
    }

    public function headings(): array
    {
        return ['Period', 'Completed Orders', 'Gross Revenue', 'Estimated Tax', 'Net Revenue'];
    }
}

<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PersonalOrdersExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function __construct(private readonly Collection $orders)
    {
    }

    public function collection(): Collection
    {
        return $this->orders->map(function ($order) {
            return [
                $order->id,
                $order->customer_name ?: $order->user?->name,
                $order->customer_email ?: $order->user?->email,
                $order->status,
                $order->orderItems->sum('quantity'),
                $order->total_amount,
                $order->payment_method_label,
                $order->delivery_option_label,
                optional($order->created_at)?->toDateTimeString(),
            ];
        });
    }

    public function headings(): array
    {
        return ['Order ID', 'Customer', 'Email', 'Status', 'Items', 'Total Amount', 'Payment Method', 'Delivery Option', 'Created At'];
    }
}

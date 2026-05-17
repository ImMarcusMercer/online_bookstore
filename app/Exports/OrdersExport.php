<?php

namespace App\Exports;

use App\Models\Order;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromQuery, ShouldQueue, WithHeadings, WithMapping
{
    use Exportable;

    public function __construct(protected array $filters = [])
    {
    }

    public function query()
    {
        return Order::query()
            ->with(['user', 'orderItems'])
            ->when(($this->filters['status'] ?? null), fn ($query, $value) => $query->where('status', $value))
            ->when(($this->filters['user_id'] ?? null), fn ($query, $value) => $query->where('user_id', $value))
            ->when(($this->filters['from'] ?? null), fn ($query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when(($this->filters['to'] ?? null), fn ($query, $value) => $query->whereDate('created_at', '<=', $value))
            ->orderByDesc('id');
    }

    public function headings(): array
    {
        return [
            'Order ID', 'Customer', 'Email', 'Status', 'Items', 'Total Amount', 'Payment Method', 'Delivery Option', 'Created At',
        ];
    }

    public function map($order): array
    {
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
    }
}

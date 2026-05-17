<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\User;
use App\Notifications\DailySalesReportNotification;
use App\Support\ScheduledTaskRecorder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateDailySalesReport extends Command
{
    protected $signature = 'report:generate-daily';
    protected $description = 'Generate and notify administrators of the daily sales report';

    public function handle(): int
    {
        $task = ScheduledTaskRecorder::start('Daily sales report', $this->signature);

        $orders = Order::query()
            ->where('status', 'completed')
            ->whereDate('created_at', now()->subDay()->toDateString())
            ->with('orderItems.book')
            ->get();

        $bookTotals = [];
        foreach ($orders as $order) {
            foreach ($order->orderItems as $item) {
                $title = $item->book?->title ?? 'Unknown';
                $bookTotals[$title] = ($bookTotals[$title] ?? 0) + $item->quantity;
            }
        }

        arsort($bookTotals);

        $summary = [
            'completed_orders' => $orders->count(),
            'revenue' => (float) $orders->sum('total_amount'),
            'top_title' => array_key_first($bookTotals),
        ];

        foreach (User::admins()->get() as $admin) {
            $admin->notify(new DailySalesReportNotification($summary));
        }

        ScheduledTaskRecorder::finish($task, 'completed', 'Daily sales report generated.', $summary);
        $this->info('Daily sales report generated.');

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Support\ScheduledTaskRecorder;
use Illuminate\Console\Command;

class CleanPendingOrders extends Command
{
    protected $signature = 'order:cleanup-pending';
    protected $description = 'Cancel or remove pending orders older than 24 hours';

    public function handle(): int
    {
        $task = ScheduledTaskRecorder::start('Pending order cleanup', $this->signature);

        $pendingOrders = Order::query()
            ->where('status', 'pending')
            ->where('created_at', '<', now()->subDay())
            ->with('orderItems')
            ->get();

        $cancelled = 0;
        $deleted = 0;

        foreach ($pendingOrders as $order) {
            if ($order->customer_email || $order->customer_name) {
                $order->update(['status' => 'cancelled']);
                $cancelled++;
            } else {
                $order->orderItems()->delete();
                $order->delete();
                $deleted++;
            }
        }

        $summary = "Cancelled {$cancelled} pending orders and removed {$deleted} abandoned carts.";
        ScheduledTaskRecorder::finish($task, 'completed', $summary, compact('cancelled', 'deleted'));
        $this->info($summary);

        return self::SUCCESS;
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Notifications\OrderStatusUpdatedNotification;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['user', 'orderItems'])
            ->where('status', '!=', 'pending')
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status')->toString());
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['user', 'orderItems.book']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('updateStatus', $order);

        $validated = $request->validate([
            'status' => ['required', 'in:processing,completed,cancelled'],
        ]);

        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        if ($oldStatus === $newStatus) {
            return back()->with('success', 'Order status was already set to '.$newStatus.'.');
        }

        if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
            foreach ($order->orderItems as $item) {
                $item->book?->increment('stock_quantity', $item->quantity);
            }
        }

        if ($oldStatus === 'cancelled' && in_array($newStatus, ['processing', 'completed'], true)) {
            foreach ($order->orderItems as $item) {
                if ($item->book) {
                    $item->book->decrement('stock_quantity', $item->quantity);
                }
            }
        }

        $order->update(['status' => $newStatus]);
        $order->user?->notify(new OrderStatusUpdatedNotification($order->fresh('orderItems.book')));

        AuditLogger::custom('order_status_updated', [
            'old_values' => ['status' => $oldStatus],
            'new_values' => ['status' => $newStatus],
        ], Order::class, $order->id);

        return back()->with('success', 'Order status updated successfully.');
    }
}

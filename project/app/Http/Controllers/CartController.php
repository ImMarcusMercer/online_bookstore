<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\AdminNewOrderNotification;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CartController extends Controller
{
    private function getOrCreateCart(): Order
    {
        return Order::firstOrCreate(
            ['user_id' => auth()->id(), 'status' => 'pending'],
            ['total_amount' => 0]
        );
    }

    private function refreshTotal(Order $order): void
    {
        $total = $order->items()->sum(DB::raw('quantity * unit_price'));
        $order->update(['total_amount' => $total]);
    }

    public function index(): View
    {
        $order = Order::with(['items.book.category'])
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->latest()
            ->first();

        return view('layout.booklist', compact('order'));
    }

    public function add(Book $book, Request $request): RedirectResponse
    {
        $qty = max(1, (int) $request->input('quantity', 1));

        if ($book->stock_quantity < $qty) {
            return back()->with('error', 'The requested quantity is not available.');
        }

        $order = $this->getOrCreateCart();
        $item = $order->items()->where('book_id', $book->id)->first();

        if ($item) {
            if (($item->quantity + $qty) > $book->stock_quantity) {
                return back()->with('error', 'You cannot add more than the available stock.');
            }

            $item->update(['quantity' => $item->quantity + $qty]);
        } else {
            $order->items()->create([
                'book_id' => $book->id,
                'quantity' => $qty,
                'unit_price' => $book->price,
            ]);
        }

        $this->refreshTotal($order);

        return redirect()->route('cart.index')->with('success', 'Added to cart.');
    }

    public function updateItem(Request $request, OrderItem $item): RedirectResponse
    {
        abort_unless($item->order->user_id === auth()->id(), 403);
        abort_unless($item->order->status === 'pending', 403);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($item->book && $data['quantity'] > $item->book->stock_quantity) {
            return back()->with('error', 'The requested quantity is not available.');
        }

        $item->update(['quantity' => $data['quantity']]);
        $this->refreshTotal($item->order);

        return back()->with('success', 'Cart updated.');
    }

    public function removeItem(OrderItem $item): RedirectResponse
    {
        abort_unless($item->order->user_id === auth()->id(), 403);
        abort_unless($item->order->status === 'pending', 403);

        $order = $item->order;
        $item->delete();
        $this->refreshTotal($order);

        return back()->with('success', 'Removed from cart.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $order = Order::with(['items.book', 'user'])
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();

        if ($order->items->isEmpty()) {
            return back()->with('error', 'Cart is empty.');
        }

        foreach ($order->items as $item) {
            if (! $item->book || $item->book->stock_quantity < $item->quantity) {
                return back()->with('error', 'One or more items no longer have enough stock.');
            }
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'payment_method' => ['required', Rule::in(array_keys(Order::PAYMENT_METHODS))],
            'delivery_option' => ['required', Rule::in(array_keys(Order::DELIVERY_OPTIONS))],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            foreach ($order->items as $item) {
                $item->book->decrement('stock_quantity', $item->quantity);
            }

            $this->refreshTotal($order);
            $order->update(array_merge($validated, ['status' => 'processing']));
        });

        $order->refresh()->load(['user', 'orderItems.book']);
        $order->user?->notify(new OrderPlacedNotification($order));

        $admins = User::admins()->get();
        foreach ($admins as $admin) {
            $admin->notify(new AdminNewOrderNotification($order));
        }

        return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully.');
    }
}

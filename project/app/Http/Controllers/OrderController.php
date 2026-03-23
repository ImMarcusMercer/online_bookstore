<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with('orderItems.book')
            ->where('user_id', Auth::id())
            ->where('status', '!=', 'pending')
            ->latest()
            ->get();

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['orderItems.book', 'user']);

        return view('orders.show', compact('order'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'book_id' => ['required', 'exists:books,id'],
        ]);

        $book = Book::findOrFail($request->book_id);

        if ($book->stock_quantity < 1) {
            return back()->with('error', 'That book is currently out of stock.');
        }

        $order = Order::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'status' => 'pending',
            ],
            [
                'total_amount' => 0,
            ]
        );

        $item = $order->orderItems()->where('book_id', $book->id)->first();

        if ($item) {
            if (($item->quantity + 1) > $book->stock_quantity) {
                return back()->with('error', 'You cannot add more than the available stock.');
            }

            $item->increment('quantity');
        } else {
            $order->orderItems()->create([
                'book_id' => $book->id,
                'quantity' => 1,
                'unit_price' => $book->price,
            ]);
        }

        $order->update([
            'total_amount' => $order->orderItems()->sum(DB::raw('quantity * unit_price')),
        ]);

        return back()->with('success', 'Book added to your cart.');
    }
}

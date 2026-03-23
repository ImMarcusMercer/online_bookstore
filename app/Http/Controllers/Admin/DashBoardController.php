<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $recentOrders = Order::with(['user', 'orderItems'])
            ->where('status', '!=', 'pending')
            ->latest()
            ->take(8)
            ->get();

        $statusSummary = Order::query()
            ->select('status', DB::raw('count(*) as total'))
            ->where('status', '!=', 'pending')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentReviews = Review::with(['user', 'book'])
            ->latest()
            ->take(6)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'users' => User::count(),
                'books' => Book::count(),
                'categories' => Category::count(),
                'orders' => Order::where('status', '!=', 'pending')->count(),
            ],
            'recentOrders' => $recentOrders,
            'statusSummary' => $statusSummary,
            'recentReviews' => $recentReviews,
        ]);
    }
}

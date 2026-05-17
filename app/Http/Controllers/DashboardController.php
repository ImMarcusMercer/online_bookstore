<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|\Illuminate\Http\RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $recentOrders = $user->orders()
            ->with(['orderItems.book'])
            ->where('status', '!=', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $orderSummary = $user->orders()
            ->select('status', DB::raw('count(*) as total'))
            ->where('status', '!=', 'pending')
            ->groupBy('status')
            ->pluck('total', 'status');

        $recentBooks = OrderItem::query()
            ->with('book')
            ->whereHas('order', function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->whereIn('status', ['processing', 'completed']);
            })
            ->latest()
            ->take(6)
            ->get();

        $recentReviews = $user->reviews()
            ->with('book')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', [
            'user' => $user,
            'totalOrders' => (int) $user->orders()->where('status', '!=', 'pending')->count(),
            'totalReviews' => (int) $user->reviews()->count(),
            'recentOrders' => $recentOrders,
            'orderSummary' => $orderSummary,
            'recentBooks' => $recentBooks,
            'recentReviews' => $recentReviews,
        ]);
    }
}

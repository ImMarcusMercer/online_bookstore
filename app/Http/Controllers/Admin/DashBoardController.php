<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiRateLimitHit;
use App\Models\AuditLog;
use App\Models\BackupMonitoring;
use App\Models\Book;
use App\Models\Category;
use App\Models\ExportLog;
use App\Models\ImportLog;
use App\Models\Order;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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
                'pending_carts' => Order::where('status', 'pending')->count(),
            ],
            'recentOrders' => $recentOrders,
            'statusSummary' => $statusSummary,
            'recentReviews' => $recentReviews,
            'recentImports' => Schema::hasTable('import_logs')
                ? ImportLog::latest()->take(5)->get()
                : collect(),
            'recentExports' => Schema::hasTable('export_logs')
                ? ExportLog::latest()->take(5)->get()
                : collect(),
            'backupStatus' => Schema::hasTable('backup_monitoring')
                ? BackupMonitoring::latest()->first()
                : null,
            'auditSummary' => Schema::hasTable('audit_logs')
                ? AuditLog::query()
                    ->select('event', DB::raw('count(*) as total'))
                    ->groupBy('event')
                    ->pluck('total', 'event')
                : collect(),
            'apiStats' => Schema::hasTable('api_rate_limits')
                ? ApiRateLimitHit::query()
                    ->select('route', DB::raw('count(*) as total'))
                    ->groupBy('route')
                    ->orderByDesc('total')
                    ->take(5)
                    ->get()
                : collect(),
            'systemHealth' => [
                'failed_jobs' => Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0,
                'queue_jobs' => Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0,
                'database_size_mb' => file_exists(database_path('database.sqlite')) ? round(filesize(database_path('database.sqlite')) / 1024 / 1024, 2) : null,
            ],
        ]);
    }
}

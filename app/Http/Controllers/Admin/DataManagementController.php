<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApiRateLimitHit;
use App\Models\AuditLog;
use App\Models\BackupMonitoring;
use App\Models\Book;
use App\Models\QueryPerformanceLog;
use App\Models\ExportLog;
use App\Models\ImportLog;
use App\Models\ScheduledTask;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DataManagementController extends Controller
{
    public function index(): View
    {
        $defaultDisk = (string) config('filesystems.default', 'local');
        $databasePath = database_path('database.sqlite');

        return view('admin.data-management.index', [
            'recentImports' => Schema::hasTable('import_logs')
                ? ImportLog::latest()->take(5)->get()
                : collect(),
            'recentExports' => Schema::hasTable('export_logs')
                ? ExportLog::latest()->take(5)->get()
                : collect(),
            'backupStatus' => Schema::hasTable('backup_monitoring')
                ? BackupMonitoring::latest()->first()
                : null,
            'recentTasks' => Schema::hasTable('scheduled_tasks')
                ? ScheduledTask::latest()->take(6)->get()
                : collect(),
            'apiUsage' => Schema::hasTable('api_rate_limits')
                ? ApiRateLimitHit::query()
                    ->select('route', DB::raw('count(*) as total'))
                    ->groupBy('route')
                    ->orderByDesc('total')
                    ->take(5)
                    ->get()
                : collect(),
            'auditSummary' => Schema::hasTable('audit_logs')
                ? AuditLog::query()
                    ->select('event', DB::raw('count(*) as total'))
                    ->groupBy('event')
                    ->pluck('total', 'event')
                : collect(),
            'health' => [
                'database_size' => file_exists($databasePath) ? round(filesize($databasePath) / 1024 / 1024, 2).' MB' : 'Unknown',
                'failed_jobs' => Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : 0,
                'queue_backlog' => Schema::hasTable('jobs') ? DB::table('jobs')->count() : 0,
                'storage_usage' => config('filesystems.disks.'.$defaultDisk) ? 'Configured' : 'Not configured',
            ],
            'scalability' => [
                'book_count' => Schema::hasTable('books') ? Book::query()->count() : 0,
                'active_book_count' => Schema::hasColumn('books', 'is_active') ? Book::query()->where('is_active', true)->count() : 0,
                'cache_driver' => config('cache.default'),
                'queue_connection' => config('queue.default'),
                'scout_driver' => config('scout.driver', 'not configured'),
                'read_hosts' => config('database.connections.mysql.read.host', []),
            ],
            'performanceLogs' => Schema::hasTable('query_performance_logs')
                ? QueryPerformanceLog::latest()->take(5)->get()
                : collect(),
            'bestsellerStats' => Schema::hasTable('mv_bestseller_stats')
                ? DB::table('mv_bestseller_stats')->join('categories', 'categories.id', '=', 'mv_bestseller_stats.category_id')->select('categories.name', 'mv_bestseller_stats.*')->orderByDesc('bestseller_count')->take(5)->get()
                : collect(),
        ]);
    }
}

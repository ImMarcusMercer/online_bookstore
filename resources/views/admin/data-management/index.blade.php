@extends('layout.main')

@section('title', 'Data Management')

@push('styles')
<style>
    .wrap{max-width:1200px;margin:0 auto}.title{font-size:30px;font-weight:900;color:#fff;margin-bottom:6px}.subtitle{color:rgba(255,255,255,.8);margin-bottom:18px}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}.card{background:rgba(255,255,255,.94);border-radius:18px;border:1px solid rgba(43,27,18,.12)}.head{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);font-weight:900}.body{padding:16px}.item{padding:12px 14px;border-radius:12px;background:#fafaf9;border:1px solid rgba(43,27,18,.08);margin-bottom:10px}.pill{display:inline-flex;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:900;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;margin:0 8px 8px 0}@media(max-width:900px){.grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="title">Data Management Overview</div>
    <div class="subtitle">Operational visibility for Activity 6 and Lab 7 scalability features.</div>

    <div class="grid">
        <div class="card">
            <div class="head">Recent Imports</div>
            <div class="body">
                @forelse($recentImports as $log)
                    <div class="item"><strong>{{ $log->filename }}</strong><br>Status: {{ $log->status }} | Success: {{ $log->rows_succeeded }} | Failed: {{ $log->rows_failed }}</div>
                @empty
                    <div class="item">No import logs available.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="head">Recent Exports</div>
            <div class="body">
                @forelse($recentExports as $log)
                    <div class="item"><strong>{{ $log->filename }}</strong><br>Type: {{ $log->type }} | Format: {{ strtoupper($log->format) }} | Status: {{ $log->status }}</div>
                @empty
                    <div class="item">No export logs available.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="head">Audit Summary</div>
            <div class="body">
                @forelse($auditSummary as $event => $count)
                    <span class="pill">{{ $event }}: {{ $count }}</span>
                @empty
                    <span class="pill">No audit events yet</span>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="head">System Health</div>
            <div class="body">
                <span class="pill">DB: {{ $health['database_size'] }}</span>
                <span class="pill">Failed Jobs: {{ $health['failed_jobs'] }}</span>
                <span class="pill">Queue Backlog: {{ $health['queue_backlog'] }}</span>
                <span class="pill">Storage: {{ $health['storage_usage'] }}</span>
            </div>
        </div>

        <div class="card">
            <div class="head">Scheduled Tasks</div>
            <div class="body">
                @forelse($recentTasks as $task)
                    <div class="item"><strong>{{ $task->command }}</strong><br>{{ $task->status }} | {{ $task->summary }}</div>
                @empty
                    <div class="item">No task runs available.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="head">API Usage</div>
            <div class="body">
                @forelse($apiUsage as $row)
                    <div class="item"><strong>{{ $row->route ?: 'Unknown route' }}</strong><br>Throttle hits: {{ $row->total }}</div>
                @empty
                    <div class="item">No rate limit hits recorded.</div>
                @endforelse
            </div>
        </div>


        <div class="card">
            <div class="head">Lab 7 Scalability Snapshot</div>
            <div class="body">
                <span class="pill">Books: {{ number_format($scalability['book_count']) }}</span>
                <span class="pill">Active Books: {{ number_format($scalability['active_book_count']) }}</span>
                <span class="pill">Cache: {{ $scalability['cache_driver'] }}</span>
                <span class="pill">Queue: {{ $scalability['queue_connection'] }}</span>
                <span class="pill">Scout: {{ $scalability['scout_driver'] }}</span>
            </div>
        </div>

        <div class="card">
            <div class="head">Recent Query Benchmarks</div>
            <div class="body">
                @forelse($performanceLogs as $log)
                    <div class="item"><strong>{{ $log->query_name }}</strong><br>Avg: {{ number_format($log->average_ms, 2) }} ms | Target: {{ number_format($log->target_ms, 2) }} ms | {{ $log->passed ? 'PASS' : 'REVIEW' }}</div>
                @empty
                    <div class="item">No benchmark logs yet. Run <code>php artisan benchmark:books</code>.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="head">Materialized Bestseller Stats</div>
            <div class="body">
                @forelse($bestsellerStats as $stat)
                    <div class="item"><strong>{{ $stat->name }}</strong><br>Books: {{ number_format($stat->total_books) }} | Inventory: {{ number_format($stat->total_inventory) }} | Bestseller Count: {{ number_format($stat->bestseller_count) }}</div>
                @empty
                    <div class="item">No materialized stats yet. Run <code>php artisan app:refresh-materialized-views</code>.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

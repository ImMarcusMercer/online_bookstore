@extends('layout.main')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .wrap{max-width:1200px;margin:0 auto}
    .head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:18px}
    .title{font-size:32px;font-weight:900;color:#f5f5f4}
    .subtitle{margin-top:6px;font-size:14px;color:rgba(255,255,255,.78)}
    .actions{display:flex;gap:10px;flex-wrap:wrap}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none}
    .btn-primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}
    .btn-ghost{background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:16px}
    .card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}
    .metric{padding:18px}.metric-k{font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:rgba(43,27,18,.65);font-weight:900}.metric-v{margin-top:8px;font-size:28px;font-weight:900;color:#2b1b12}
    .layout{display:grid;grid-template-columns:1.2fr .8fr;gap:14px}
    .section-head{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);font-weight:900;color:#2b1b12;background:linear-gradient(135deg, rgba(255,255,255,.7), rgba(255,255,255,.92))}
    .section-body{padding:16px}
    .table{display:grid;gap:10px}.item{padding:12px 14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}.item-title{font-weight:900;color:#2b1b12}.item-meta{font-size:13px;color:rgba(43,27,18,.72);margin-top:4px}
    .pill{display:inline-flex;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:900;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;margin:0 8px 8px 0}
    @media (max-width: 900px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.layout{grid-template-columns:1fr}}
    @media (max-width: 640px){.grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Admin Dashboard</div>
            <div class="subtitle">System totals, recent transactions, and customer activity.</div>
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('admin.books.index') }}">Manage Books</a>
            <a class="btn btn-ghost" href="{{ route('admin.categories.index') }}">Manage Categories</a>
            <a class="btn btn-ghost" href="{{ route('admin.orders.index') }}">Manage Orders</a>
        </div>
    </div>

    <div class="grid">
        <div class="card metric"><div class="metric-k">Users</div><div class="metric-v">{{ $stats['users'] }}</div></div>
        <div class="card metric"><div class="metric-k">Books</div><div class="metric-v">{{ $stats['books'] }}</div></div>
        <div class="card metric"><div class="metric-k">Categories</div><div class="metric-v">{{ $stats['categories'] }}</div></div>
        <div class="card metric"><div class="metric-k">Orders</div><div class="metric-v">{{ $stats['orders'] }}</div></div>
    </div>

    <div class="layout">
        <div class="card">
            <div class="section-head">Recent Orders</div>
            <div class="section-body table">
                @forelse($recentOrders as $order)
                    <a class="item" href="{{ route('admin.orders.show', $order) }}">
                        <div class="item-title">Order #{{ $order->id }} · {{ $order->user?->name ?? 'Unknown customer' }}</div>
                        <div class="item-meta">Status: {{ ucfirst($order->status) }} · Items: {{ $order->orderItems->count() }} · Total: ₱ {{ number_format($order->total_amount, 2) }}</div>
                    </a>
                @empty
                    <div class="item"><div class="item-title">No placed orders yet</div></div>
                @endforelse
            </div>
        </div>

        <div style="display:grid;gap:14px;">
            <div class="card">
                <div class="section-head">Order Status Summary</div>
                <div class="section-body">
                    <span class="pill">Processing: {{ $statusSummary['processing'] ?? 0 }}</span>
                    <span class="pill">Completed: {{ $statusSummary['completed'] ?? 0 }}</span>
                    <span class="pill">Cancelled: {{ $statusSummary['cancelled'] ?? 0 }}</span>
                </div>
            </div>

            <div class="card">
                <div class="section-head">Recent Reviews</div>
                <div class="section-body table">
                    @forelse($recentReviews as $review)
                        <div class="item">
                            <div class="item-title">{{ $review->book?->title ?? 'Deleted book' }}</div>
                            <div class="item-meta">{{ $review->user?->name ?? 'Unknown user' }} · {{ $review->rating }}/5 · {{ $review->comment ?: 'No comment' }}</div>
                        </div>
                    @empty
                        <div class="item"><div class="item-title">No reviews yet</div></div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

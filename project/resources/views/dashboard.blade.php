@extends('layout.main')

@section('title', 'Dashboard')

@push('styles')
<style>
    .wrap{max-width:1200px;margin:0 auto}
    .head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:18px}
    .title{font-size:32px;font-weight:900;color:#f5f5f4}
    .subtitle{margin-top:6px;font-size:14px;color:rgba(255,255,255,.78)}
    .grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;margin-bottom:16px}
    .card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}
    .metric{padding:18px}
    .metric-k{font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:rgba(43,27,18,.65);font-weight:900}
    .metric-v{margin-top:8px;font-size:28px;font-weight:900;color:#2b1b12}
    .layout{display:grid;grid-template-columns:1.35fr .95fr;gap:14px}
    .section-head{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);font-weight:900;color:#2b1b12;background:linear-gradient(135deg, rgba(255,255,255,.7), rgba(255,255,255,.92))}
    .section-body{padding:16px}
    .list{display:grid;gap:10px}
    .item{padding:12px 14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}
    .item-title{font-weight:900;color:#2b1b12}
    .item-meta{font-size:13px;color:rgba(43,27,18,.72);margin-top:4px}
    .pill{display:inline-flex;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:900;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12}
    .status-grid{display:flex;gap:8px;flex-wrap:wrap}
    .actions{display:flex;gap:10px;flex-wrap:wrap}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none}
    .btn-primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}
    .btn-ghost{background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    @media (max-width: 900px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}.layout{grid-template-columns:1fr}}
    @media (max-width: 640px){.grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Welcome, {{ $user->name }}</div>
            <div class="subtitle">Your account dashboard, order activity, and security status.</div>
        </div>
        <div class="actions">
            <a class="btn btn-primary" href="{{ route('books.index') }}">Browse Books</a>
            <a class="btn btn-ghost" href="{{ route('profile.edit') }}">Manage Profile</a>
        </div>
    </div>

    <div class="grid">
        <div class="card metric"><div class="metric-k">Total Orders</div><div class="metric-v">{{ $totalOrders }}</div></div>
        <div class="card metric"><div class="metric-k">Verified Email</div><div class="metric-v">{{ $user->hasVerifiedEmail() ? 'Yes' : 'No' }}</div></div>
        <div class="card metric"><div class="metric-k">2FA</div><div class="metric-v">{{ $user->hasTwoFactorEnabled() ? 'Enabled' : 'Disabled' }}</div></div>
        <div class="card metric"><div class="metric-k">Submitted Reviews</div><div class="metric-v">{{ $recentReviews->count() }}</div></div>
    </div>

    <div class="layout">
        <div class="list" style="gap:14px;">
            <div class="card">
                <div class="section-head">Recent Orders</div>
                <div class="section-body list">
                    @forelse($recentOrders as $order)
                        <a class="item" href="{{ route('orders.show', $order) }}">
                            <div class="item-title">Order #{{ $order->id }}</div>
                            <div class="item-meta">Status: {{ ucfirst($order->status) }} · Total: ₱ {{ number_format($order->total_amount, 2) }}</div>
                        </a>
                    @empty
                        <div class="item">
                            <div class="item-title">No orders yet</div>
                            <div class="item-meta">Checkout your cart to start seeing orders here.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="section-head">Recently Purchased Books</div>
                <div class="section-body list">
                    @forelse($recentBooks as $item)
                        <div class="item">
                            <div class="item-title">{{ $item->book?->title ?? 'Deleted book' }}</div>
                            <div class="item-meta">Qty: {{ $item->quantity }} · Price: ₱ {{ number_format($item->unit_price, 2) }}</div>
                        </div>
                    @empty
                        <div class="item">
                            <div class="item-title">No purchases yet</div>
                            <div class="item-meta">Books from your completed or processing orders appear here.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="list" style="gap:14px;">
            <div class="card">
                <div class="section-head">Order Status Summary</div>
                <div class="section-body">
                    <div class="status-grid">
                        <span class="pill">Processing: {{ $orderSummary['processing'] ?? 0 }}</span>
                        <span class="pill">Completed: {{ $orderSummary['completed'] ?? 0 }}</span>
                        <span class="pill">Cancelled: {{ $orderSummary['cancelled'] ?? 0 }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="section-head">Review Activity</div>
                <div class="section-body list">
                    @forelse($recentReviews as $review)
                        <div class="item">
                            <div class="item-title">{{ $review->book?->title ?? 'Deleted book' }}</div>
                            <div class="item-meta">Rating: {{ $review->rating }}/5 · {{ $review->comment ?: 'No comment provided.' }}</div>
                        </div>
                    @empty
                        <div class="item">
                            <div class="item-title">No reviews yet</div>
                            <div class="item-meta">Reviews appear here after you review purchased books.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="section-head">Quick Links</div>
                <div class="section-body actions">
                    <a class="btn btn-primary" href="{{ route('books.index') }}">Browse Books</a>
                    <a class="btn btn-ghost" href="{{ route('orders.index') }}">View Orders</a>
                    <a class="btn btn-ghost" href="{{ route('profile.edit') }}">Security Settings</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layout.main')

@section('title', 'My Orders')

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.head{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}
    .list{display:grid;gap:14px}.card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);padding:18px}.item-title{font-weight:900;color:#2b1b12}.item-meta{margin-top:6px;color:rgba(43,27,18,.72)}.pill{display:inline-flex;margin-top:10px;padding:6px 10px;border-radius:999px;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;font-weight:900;font-size:12px}.line{margin-top:8px;color:rgba(43,27,18,.78)}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">My Orders</div>
            <div class="subtitle">Placed and processed orders appear here.</div>
        </div>
    </div>

    <div class="list">
        @forelse($orders as $order)
            <a class="card" href="{{ route('orders.show', $order) }}">
                <div class="item-title">Order #{{ $order->id }}</div>
                <div class="item-meta">Placed {{ $order->created_at->format('M d, Y h:i A') }} · Total: ₱ {{ number_format((float) $order->total_amount, 2) }}</div>
                <div class="line">{{ $order->payment_method_label }} · {{ $order->delivery_option_label }}</div>
                <div class="line">{{ $order->formatted_address ?: 'No saved address.' }}</div>
                <div class="pill">{{ ucfirst($order->status) }}</div>
            </a>
        @empty
            <div class="card"><div class="item-title">No orders yet</div><div class="item-meta">Checkout your cart to place your first order.</div></div>
        @endforelse
    </div>
</div>
@endsection

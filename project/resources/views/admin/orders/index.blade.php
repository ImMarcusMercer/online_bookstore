@extends('layout.main')

@section('title', 'Manage Orders')

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.head{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}
    .filter{display:flex;gap:10px;flex-wrap:wrap}.filter select,.filter button{padding:10px 12px;border-radius:12px;border:1px solid rgba(43,27,18,.18)}.filter button{font-weight:900;cursor:pointer}
    .list{display:grid;gap:14px}.card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);padding:18px}.item-title{font-weight:900;color:#2b1b12}.item-meta{margin-top:6px;color:rgba(43,27,18,.72)}.pill{display:inline-flex;margin-top:10px;padding:6px 10px;border-radius:999px;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;font-weight:900;font-size:12px}.line{margin-top:8px;color:rgba(43,27,18,.78)}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Manage Orders</div>
            <div class="subtitle">Review placed orders, shipping details, and update their status.</div>
        </div>
        <form class="filter" method="GET">
            <select name="status">
                <option value="">All statuses</option>
                <option value="processing" @selected(request('status') === 'processing')>Processing</option>
                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
            </select>
            <button type="submit">Filter</button>
        </form>
    </div>

    <div class="list">
        @forelse($orders as $order)
            <a class="card" href="{{ route('admin.orders.show', $order) }}">
                <div class="item-title">Order #{{ $order->id }} · {{ $order->customer_name ?: ($order->user?->name ?? 'Unknown customer') }}</div>
                <div class="item-meta">{{ $order->created_at->format('M d, Y h:i A') }} · {{ $order->orderItems->count() }} items · ₱ {{ number_format((float) $order->total_amount, 2) }}</div>
                <div class="line">{{ $order->payment_method_label }} · {{ $order->delivery_option_label }}</div>
                <div class="line">{{ $order->formatted_address ?: 'No saved address.' }}</div>
                <div class="pill">{{ ucfirst($order->status) }}</div>
            </a>
        @empty
            <div class="card"><div class="item-title">No orders found</div></div>
        @endforelse
    </div>
</div>
@endsection

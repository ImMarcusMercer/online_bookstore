@extends('layout.main')

@section('title', 'Order #'.$order->id)

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.head{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}
    .btn{display:inline-flex;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}.headbar{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);font-weight:900;background:linear-gradient(135deg, rgba(255,255,255,.7), rgba(255,255,255,.92))}.body{padding:16px}.row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:16px}.row-2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-bottom:16px}.pill{display:inline-flex;padding:6px 10px;border-radius:999px;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;font-weight:900;font-size:12px}.list{display:grid;gap:10px}.item{padding:12px 14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}.item-title{font-weight:900;color:#2b1b12}.item-meta{margin-top:6px;color:rgba(43,27,18,.72)}.info-card{padding:14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}.info-label{font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:rgba(43,27,18,.65);font-weight:900}.info-value{margin-top:6px;color:#2b1b12;font-weight:700;line-height:1.5}
    @media (max-width: 760px){.row,.row-2{grid-template-columns:1fr 1fr}} @media (max-width: 580px){.row,.row-2{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Order #{{ $order->id }}</div>
            <div class="subtitle">Detailed view of your order, delivery, and payment information.</div>
        </div>
        <a class="btn" href="{{ route('orders.index') }}">← Back to Orders</a>
    </div>

    <div class="card">
        <div class="headbar">Order Summary</div>
        <div class="body">
            <div class="row">
                <div><strong>Status</strong><br><span class="pill">{{ ucfirst($order->status) }}</span></div>
                <div><strong>Total</strong><br>₱ {{ number_format((float) $order->total_amount, 2) }}</div>
                <div><strong>Placed</strong><br>{{ $order->created_at->format('M d, Y h:i A') }}</div>
                <div><strong>Items</strong><br>{{ $order->orderItems->count() }}</div>
            </div>

            <div class="row-2">
                <div class="info-card">
                    <div class="info-label">Customer details</div>
                    <div class="info-value">
                        {{ $order->customer_name ?: ($order->user?->name ?? '—') }}<br>
                        {{ $order->customer_email ?: ($order->user?->email ?? '—') }}<br>
                        {{ $order->customer_phone ?: 'No mobile number saved.' }}
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-label">Delivery & payment</div>
                    <div class="info-value">
                        Payment: {{ $order->payment_method_label ?: '—' }}<br>
                        Delivery: {{ $order->delivery_option_label ?: '—' }}<br>
                        Address: {{ $order->formatted_address ?: 'No address saved.' }}
                    </div>
                </div>
            </div>

            @if($order->notes)
                <div class="info-card" style="margin-bottom:16px;">
                    <div class="info-label">Extra notes</div>
                    <div class="info-value">{{ $order->notes }}</div>
                </div>
            @endif

            <div class="list">
                @foreach($order->orderItems as $item)
                    <div class="item">
                        <div class="item-title">{{ $item->book?->title ?? 'Deleted book' }}</div>
                        <div class="item-meta">Qty: {{ $item->quantity }} · Unit Price: ₱ {{ number_format((float) $item->unit_price, 2) }} · Line Total: ₱ {{ number_format($item->quantity * $item->unit_price, 2) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

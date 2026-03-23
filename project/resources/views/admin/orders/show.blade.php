@extends('layout.main')

@section('title', 'Admin Order #'.$order->id)

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.head{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}.btn{display:inline-flex;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}.headbar{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);font-weight:900;background:linear-gradient(135deg, rgba(255,255,255,.7), rgba(255,255,255,.92))}.body{padding:16px}.row{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-bottom:16px}.row-2{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-bottom:16px}.pill{display:inline-flex;padding:6px 10px;border-radius:999px;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;font-weight:900;font-size:12px}.list{display:grid;gap:10px}.item{padding:12px 14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}.item-title{font-weight:900;color:#2b1b12}.item-meta{margin-top:6px;color:rgba(43,27,18,.72)}.status-form{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px}.status-form select,.status-form button{padding:10px 12px;border-radius:12px;border:1px solid rgba(43,27,18,.18)}.status-form button{font-weight:900;cursor:pointer;background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}.info-card{padding:14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}.info-label{font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:rgba(43,27,18,.65);font-weight:900}.info-value{margin-top:6px;color:#2b1b12;font-weight:700;line-height:1.5}
    @media (max-width: 760px){.row,.row-2{grid-template-columns:1fr 1fr}} @media (max-width: 580px){.row,.row-2{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Order #{{ $order->id }}</div>
            <div class="subtitle">Manage status and review the saved checkout details.</div>
        </div>
        <a class="btn" href="{{ route('admin.orders.index') }}">← Back to Orders</a>
    </div>

    <div class="card">
        <div class="headbar">Order Details</div>
        <div class="body">
            <form class="status-form" method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                @csrf
                @method('PATCH')
                <label for="status"><strong>Update status</strong></label>
                <select id="status" name="status">
                    <option value="processing" @selected($order->status === 'processing')>Processing</option>
                    <option value="completed" @selected($order->status === 'completed')>Completed</option>
                    <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                </select>
                <button type="submit">Save Status</button>
            </form>

            <div class="row">
                <div><strong>Customer</strong><br>{{ $order->customer_name ?: ($order->user?->name ?? 'Unknown') }}</div>
                <div><strong>Email</strong><br>{{ $order->customer_email ?: ($order->user?->email ?? 'Unknown') }}</div>
                <div><strong>Status</strong><br><span class="pill">{{ ucfirst($order->status) }}</span></div>
                <div><strong>Total</strong><br>₱ {{ number_format((float) $order->total_amount, 2) }}</div>
            </div>

            <div class="row-2">
                <div class="info-card">
                    <div class="info-label">Customer contact</div>
                    <div class="info-value">
                        Mobile: {{ $order->customer_phone ?: 'No number saved.' }}<br>
                        Payment: {{ $order->payment_method_label ?: '—' }}<br>
                        Delivery: {{ $order->delivery_option_label ?: '—' }}
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-label">Shipping address</div>
                    <div class="info-value">{{ $order->formatted_address ?: 'No saved address.' }}</div>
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

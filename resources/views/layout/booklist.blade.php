@extends('layout.main')
@section('title', 'My Cart')

@push('styles')
<style>
    .wrap{ max-width: 1100px; margin: 0 auto; }
    .header-row{ display:flex; justify-content:space-between; align-items:flex-start; gap:12px; margin-bottom:16px; flex-wrap:wrap; }
    .title{ font-size:28px; font-weight:900; color:#f5f5f4; }
    .subtitle{ margin-top:6px; font-size:14px; color:rgba(255,255,255,0.78); }
    .card{ background:rgba(255,255,255,0.90); border:1px solid rgba(43,27,18,0.12); border-radius:16px; box-shadow:0 16px 45px rgba(0,0,0,0.18); overflow:hidden; }
    .toolbar{ padding:14px 16px; border-bottom:1px solid rgba(43,27,18,0.10); background:linear-gradient(135deg, rgba(255,255,255,0.70), rgba(255,255,255,0.92)); display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    .pill{ display:inline-flex; align-items:center; padding:8px 12px; border-radius:999px; background:rgba(59,34,23,0.08); border:1px solid rgba(59,34,23,0.10); font-size:13px; color:rgba(43,27,18,0.85); font-weight:800; }
    .table-wrap{ width:100%; overflow-x:auto; }
    table{ width:100%; border-collapse:collapse; min-width:900px; }
    thead th{ text-align:left; font-size:12px; letter-spacing:0.08em; text-transform:uppercase; padding:14px 16px; background:rgba(59,34,23,0.08); color:rgba(43,27,18,0.85); border-bottom:1px solid rgba(43,27,18,0.12); }
    tbody td{ padding:14px 16px; border-bottom:1px solid rgba(43,27,18,0.10); background:rgba(255,255,255,0.92); color:#2b1b12; vertical-align:middle; }
    .book{ display:flex; align-items:center; gap:12px; min-width:280px; }
    .cover{ width:54px; height:76px; border-radius:10px; border:1px solid rgba(43,27,18,0.15); box-shadow:0 10px 25px rgba(0,0,0,0.10); background:rgba(255,255,255,0.95); object-fit:cover; }
    .book-title{ font-weight:900; margin-bottom:2px; }
    .book-meta{ font-size:13px; color:rgba(43,27,18,0.70); }
    .qty-form{ display:flex; gap:8px; align-items:center; }
    .qty{ width:80px; padding:10px 10px; border-radius:12px; border:1px solid rgba(43,27,18,0.18); background:rgba(255,255,255,0.92); }
    .btn{ padding:9px 12px; border-radius:12px; font-weight:900; border:0; cursor:pointer; text-decoration:none; transition:transform .08s ease, opacity .2s ease; display:inline-flex; align-items:center; gap:8px; white-space:nowrap; }
    .btn-primary{ background:linear-gradient(135deg,#3b2217,#5b3a27); color:#fff; }
    .btn-danger{ background:rgba(239,68,68,0.12); border:1px solid rgba(239,68,68,0.30); color:#7f1d1d; }
    .btn-ghost{ background:rgba(255,255,255,0.75); color:#2b1b12; border:1px solid rgba(43,27,18,0.15); }
    .footerbar{ padding:14px 16px; background:rgba(255,255,255,0.92); display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap; border-top:1px solid rgba(43,27,18,0.10); align-items:center; }
    .footer-note{ color:rgba(43,27,18,0.72); font-size:13px; }
    .empty{ padding:40px 16px; text-align:center; color:rgba(43,27,18,0.75); }
    .alert{ margin:0 0 14px; padding:12px 14px; border-radius:14px; background:rgba(254,242,242,0.95); border:1px solid rgba(239,68,68,0.22); color:#7f1d1d; }
    .alert ul{ padding-left:18px; display:grid; gap:6px; }
    .modal-backdrop{ position:fixed; inset:0; background:rgba(15,12,10,0.62); display:none; align-items:center; justify-content:center; padding:18px; z-index:9999; }
    .modal-card{ width:min(900px,100%); max-height:calc(100vh - 36px); overflow:auto; background:rgba(255,255,255,0.96); border:1px solid rgba(43,27,18,0.15); border-radius:20px; box-shadow:0 24px 80px rgba(0,0,0,0.35); }
    .modal-head{ padding:16px 18px; border-bottom:1px solid rgba(43,27,18,0.10); display:flex; justify-content:space-between; gap:10px; align-items:flex-start; position:sticky; top:0; background:rgba(255,255,255,0.97); }
    .modal-title{ font-size:22px; font-weight:900; color:#2b1b12; }
    .modal-subtitle{ margin-top:6px; color:rgba(43,27,18,0.72); font-size:14px; }
    .modal-body{ padding:18px; }
    .checkout-grid{ display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:14px; }
    .field{ display:grid; gap:8px; }
    .field.full{ grid-column:1 / -1; }
    .field label{ font-size:13px; font-weight:900; color:#2b1b12; }
    .input,.select,.textarea{ width:100%; padding:11px 12px; border-radius:12px; border:1px solid rgba(43,27,18,0.16); background:#fff; color:#2b1b12; }
    .textarea{ min-height:110px; resize:vertical; }
    .summary-box{ margin-top:18px; padding:14px 16px; border-radius:16px; background:rgba(59,34,23,0.05); border:1px solid rgba(43,27,18,0.10); }
    .summary-title{ font-weight:900; color:#2b1b12; margin-bottom:8px; }
    .summary-line{ display:flex; justify-content:space-between; gap:10px; padding:6px 0; color:rgba(43,27,18,0.82); }
    .modal-actions{ margin-top:18px; display:flex; justify-content:flex-end; gap:10px; flex-wrap:wrap; }
    @media (max-width: 860px){ .checkout-grid{ grid-template-columns:1fr; } }
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="header-row">
        <div>
            <div class="title">My Cart</div>
            <div class="subtitle">Review your books, then complete the checkout form with shipping and payment details.</div>
        </div>
        <a class="btn btn-ghost" href="{{ route('books.index') }}">← Continue shopping</a>
    </div>

    @if ($errors->any())
        <div class="alert">
            <strong>Please fix these checkout fields:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="toolbar">
            <span class="pill">Status: {{ $order?->status ?? 'none' }}</span>
            <span class="pill">Items: {{ $order?->items?->count() ?? 0 }}</span>
            <span class="pill">Total: ₱ {{ $order ? number_format((float) $order->total_amount, 2) : '0.00' }}</span>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Line Total</th>
                        <th style="width:180px;">Remove</th>
                    </tr>
                </thead>
                <tbody>
                @if(!$order || $order->items->count() === 0)
                    <tr>
                        <td colspan="5">
                            <div class="empty">
                                <h3>Cart is empty</h3>
                                <p>Add books from the store page.</p>
                            </div>
                        </td>
                    </tr>
                @else
                    @foreach($order->items as $item)
                        <tr>
                            <td>
                                <div class="book">
                                    @if ($item->book?->cover_image)
                                        <img class="cover" src="{{ asset('storage/'.$item->book->cover_image) }}" alt="cover">
                                    @else
                                        <div class="cover"></div>
                                    @endif
                                    <div>
                                        <div class="book-title">{{ $item->book?->title ?? 'Deleted book' }}</div>
                                        <div class="book-meta">{{ $item->book?->author ?? '' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>₱ {{ number_format((float) $item->unit_price, 2) }}</td>
                            <td>
                                <form class="qty-form" action="{{ route('cart.item.update', $item) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input class="qty" type="number" min="1" name="quantity" value="{{ $item->quantity }}">
                                    <button class="btn btn-ghost" type="submit">Update</button>
                                </form>
                            </td>
                            <td>₱ {{ number_format($item->quantity * $item->unit_price, 2) }}</td>
                            <td>
                                <form action="{{ route('cart.item.remove', $item) }}" method="POST" onsubmit="return confirm('Remove this item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endif
                </tbody>
            </table>
        </div>

        <div class="footerbar">
            <div class="footer-note">Checkout captures the customer address, payment method, delivery option, and extra notes.</div>
            @if($order && $order->items->count() > 0)
                <button class="btn btn-primary" type="button" onclick="openCheckoutModal()">Checkout</button>
            @endif
        </div>
    </div>
</div>

@if($order && $order->items->count() > 0)
<div class="modal-backdrop" id="checkoutModal">
    <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="checkoutTitle">
        <div class="modal-head">
            <div>
                <div class="modal-title" id="checkoutTitle">Complete Checkout</div>
                <div class="modal-subtitle">Fill in the delivery and payment details before placing the order.</div>
            </div>
            <button type="button" class="btn btn-ghost" onclick="closeCheckoutModal()">Close</button>
        </div>

        <div class="modal-body">
            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <div class="checkout-grid">
                    <div class="field">
                        <label for="customer_name">Full name</label>
                        <input class="input" id="customer_name" name="customer_name" type="text" value="{{ old('customer_name', $order->customer_name ?? auth()->user()->name) }}" required>
                    </div>

                    <div class="field">
                        <label for="customer_email">Email address</label>
                        <input class="input" id="customer_email" name="customer_email" type="email" value="{{ old('customer_email', $order->customer_email ?? auth()->user()->email) }}" required>
                    </div>

                    <div class="field">
                        <label for="customer_phone">Mobile number</label>
                        <input class="input" id="customer_phone" name="customer_phone" type="text" value="{{ old('customer_phone', $order->customer_phone) }}" placeholder="09XXXXXXXXX or +63..." required>
                    </div>

                    <div class="field">
                        <label for="payment_method">Mode of payment</label>
                        <select class="select" id="payment_method" name="payment_method" required>
                            <option value="">Select payment method</option>
                            @foreach (\App\Models\Order::PAYMENT_METHODS as $value => $label)
                                <option value="{{ $value }}" @selected(old('payment_method', $order->payment_method) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field full">
                        <label for="address_line_1">Address line 1</label>
                        <input class="input" id="address_line_1" name="address_line_1" type="text" value="{{ old('address_line_1', $order->address_line_1) }}" placeholder="House no., street, barangay" required>
                    </div>

                    <div class="field full">
                        <label for="address_line_2">Address line 2 <span style="font-weight:600; color:rgba(43,27,18,0.55);">(optional)</span></label>
                        <input class="input" id="address_line_2" name="address_line_2" type="text" value="{{ old('address_line_2', $order->address_line_2) }}" placeholder="Apartment, landmark, building, subdivision">
                    </div>

                    <div class="field">
                        <label for="city">City / Municipality</label>
                        <input class="input" id="city" name="city" type="text" value="{{ old('city', $order->city) }}" required>
                    </div>

                    <div class="field">
                        <label for="province">Province</label>
                        <input class="input" id="province" name="province" type="text" value="{{ old('province', $order->province) }}" required>
                    </div>

                    <div class="field">
                        <label for="postal_code">Postal code</label>
                        <input class="input" id="postal_code" name="postal_code" type="text" value="{{ old('postal_code', $order->postal_code) }}" required>
                    </div>

                    <div class="field">
                        <label for="delivery_option">Delivery option</label>
                        <select class="select" id="delivery_option" name="delivery_option" required>
                            <option value="">Select delivery option</option>
                            @foreach (\App\Models\Order::DELIVERY_OPTIONS as $value => $label)
                                <option value="{{ $value }}" @selected(old('delivery_option', $order->delivery_option) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field full">
                        <label for="notes">Extra notes <span style="font-weight:600; color:rgba(43,27,18,0.55);">(optional)</span></label>
                        <textarea class="textarea" id="notes" name="notes" placeholder="Delivery instructions, landmark, preferred contact time, gift note, etc.">{{ old('notes', $order->notes) }}</textarea>
                    </div>
                </div>

                <div class="summary-box">
                    <div class="summary-title">Order summary</div>
                    <div class="summary-line"><span>Total items</span><strong>{{ $order->items->sum('quantity') }}</strong></div>
                    <div class="summary-line"><span>Total amount</span><strong>₱ {{ number_format((float) $order->total_amount, 2) }}</strong></div>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-ghost" onclick="closeCheckoutModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Place Order</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const checkoutModal = document.getElementById('checkoutModal');

    function openCheckoutModal() {
        if (!checkoutModal) return;
        checkoutModal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeCheckoutModal() {
        if (!checkoutModal) return;
        checkoutModal.style.display = 'none';
        document.body.style.overflow = '';
    }

    if (checkoutModal) {
        checkoutModal.addEventListener('click', (event) => {
            if (event.target === checkoutModal) closeCheckoutModal();
        });
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && checkoutModal && checkoutModal.style.display === 'flex') {
            closeCheckoutModal();
        }
    });

    @if($errors->any())
        openCheckoutModal();
    @endif
</script>
@endpush

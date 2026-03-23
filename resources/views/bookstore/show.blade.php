@extends('layout.main')

@section('title', $book->title)

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.grid{display:grid;grid-template-columns:320px 1fr;gap:16px}.card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}.cover{width:100%;height:430px;object-fit:cover;background:#fafaf9}.body{padding:16px}.title{font-size:30px;font-weight:900;color:#2b1b12}.meta{margin-top:6px;color:rgba(43,27,18,.72)}.price{margin-top:12px;font-size:22px;font-weight:900;color:#2b1b12}.desc{margin-top:14px;line-height:1.6;color:rgba(43,27,18,.84)}.actions{margin-top:16px;display:flex;gap:10px;flex-wrap:wrap}.btn{display:inline-flex;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;border:0;cursor:pointer}.btn-primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}.btn-ghost{background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}.list{display:grid;gap:10px;margin-top:16px}.item{padding:12px 14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}.item-title{font-weight:900;color:#2b1b12}.item-meta{margin-top:6px;color:rgba(43,27,18,.72)}
    @media (max-width: 900px){.grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="grid">
        <div class="card">
            @if($book->cover_image)
                <img class="cover" src="{{ asset('storage/'.$book->cover_image) }}" alt="{{ $book->title }}">
            @else
                <div class="cover"></div>
            @endif
        </div>

        <div class="card">
            <div class="body">
                <div class="title">{{ $book->title }}</div>
                <div class="meta">by {{ $book->author }} · {{ $book->category?->name ?? 'No category' }}</div>
                <div class="price">₱ {{ number_format($book->price, 2) }}</div>
                <div class="meta">Stock: {{ $book->stock_quantity }} · ISBN: {{ $book->isbn }}</div>
                <div class="desc">{{ $book->description ?: 'No description provided.' }}</div>

                <div class="actions">
                    @auth
                        @if(auth()->user()->hasVerifiedEmail())
                            <form method="POST" action="{{ route('cart.add', $book) }}">
                                @csrf
                                <button class="btn btn-primary" type="submit">Add to Cart</button>
                            </form>
                        @else
                            <a class="btn btn-ghost" href="{{ route('verification.notice') }}">Verify email to order</a>
                        @endif
                    @else
                        <a class="btn btn-primary" href="{{ route('login') }}">Login to order</a>
                    @endauth
                    <a class="btn btn-ghost" href="{{ route('books.index') }}">Back to Books</a>
                </div>

                <div class="list">
                    @forelse($book->reviews as $review)
                        <div class="item">
                            <div class="item-title">{{ $review->user?->name ?? 'Unknown user' }} · {{ $review->rating }}/5</div>
                            <div class="item-meta">{{ $review->comment ?: 'No comment provided.' }}</div>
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

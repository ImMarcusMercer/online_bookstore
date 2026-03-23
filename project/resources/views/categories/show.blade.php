@extends('layout.main')

@section('title', $category->name)

@push('styles')
<style>
    .wrap{max-width:1200px;margin:0 auto}.head{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}
    .btn{display:inline-flex;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}.card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}.body{padding:14px}.book-title{font-weight:900;color:#2b1b12}.meta{margin-top:6px;color:rgba(43,27,18,.72)}.price{margin-top:10px;font-weight:900;color:#2b1b12}
    @media (max-width: 1000px){.grid{grid-template-columns:repeat(3,minmax(0,1fr))}}@media (max-width: 780px){.grid{grid-template-columns:repeat(2,minmax(0,1fr))}}@media (max-width: 560px){.grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">{{ $category->name }}</div>
            <div class="subtitle">{{ $category->description ?: 'Books under this category.' }}</div>
        </div>
        <a class="btn" href="{{ route('categories.index') }}">← Back to Categories</a>
    </div>

    <div class="grid">
        @forelse($books as $book)
            <a class="card" href="{{ route('books.show', $book) }}">
                <div class="body">
                    <div class="book-title">{{ $book->title }}</div>
                    <div class="meta">by {{ $book->author }}</div>
                    <div class="price">₱ {{ number_format($book->price, 2) }}</div>
                </div>
            </a>
        @empty
            <div class="card"><div class="body"><div class="book-title">No books yet</div></div></div>
        @endforelse
    </div>
</div>
@endsection

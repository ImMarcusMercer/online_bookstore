@extends('layout.main')

@section('title', 'Categories')

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.head{margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}
    .grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}.card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);padding:18px}
    .name{font-size:20px;font-weight:900;color:#2b1b12}.meta{margin-top:8px;color:rgba(43,27,18,.72);line-height:1.5}.pill{margin-top:14px;display:inline-flex;padding:6px 10px;border-radius:999px;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;font-weight:900;font-size:12px}
    @media (max-width: 860px){.grid{grid-template-columns:1fr 1fr}}@media (max-width: 640px){.grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div class="title">Categories</div>
        <div class="subtitle">Browse books by category.</div>
    </div>
    <div class="grid">
        @forelse($categories as $category)
            <a class="card" href="{{ route('categories.show', $category) }}">
                <div class="name">{{ $category->name }}</div>
                <div class="meta">{{ $category->description ?: 'No description provided yet.' }}</div>
                <div class="pill">{{ $category->books_count }} books</div>
            </a>
        @empty
            <div class="card"><div class="name">No categories yet</div></div>
        @endforelse
    </div>
</div>
@endsection

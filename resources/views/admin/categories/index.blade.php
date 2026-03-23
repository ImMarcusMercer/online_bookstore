@extends('layout.main')

@section('title', 'Manage Categories')

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.head{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}
    .btn{display:inline-flex;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none}.btn-primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}.btn-ghost{background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .list{display:grid;gap:14px}.card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);padding:18px;display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap}.name{font-weight:900;color:#2b1b12}.meta{margin-top:6px;color:rgba(43,27,18,.72)}.actions{display:flex;gap:10px;flex-wrap:wrap}.danger{background:rgba(239,68,68,.12);border:1px solid rgba(239,68,68,.3);color:#7f1d1d}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Manage Categories</div>
            <div class="subtitle">Create, edit, and remove bookstore categories.</div>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">+ Add Category</a>
    </div>

    <div class="list">
        @forelse($categories as $category)
            <div class="card">
                <div>
                    <div class="name">{{ $category->name }}</div>
                    <div class="meta">{{ $category->description ?: 'No description provided.' }} · {{ $category->books_count }} books</div>
                </div>
                <div class="actions">
                    <a class="btn btn-ghost" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn danger">Delete</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="card"><div class="name">No categories yet</div></div>
        @endforelse
    </div>
</div>
@endsection

@extends('layout.main')

@section('title', 'Edit Category')

@push('styles')
<style>
    .wrap{max-width:900px;margin:0 auto}.head{display:flex;justify-content:space-between;gap:14px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px}.title{font-size:30px;font-weight:900;color:#f5f5f4}.subtitle{margin-top:6px;color:rgba(255,255,255,.78)}.btn{display:inline-flex;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}.body{padding:16px}.field{display:grid;gap:8px;margin-bottom:14px}.field label{font-weight:900;color:#2b1b12}.field input,.field textarea{width:100%;padding:12px;border-radius:12px;border:1px solid rgba(43,27,18,.18)}.actions{padding:16px;border-top:1px solid rgba(43,27,18,.1);display:flex;justify-content:flex-end}.submit{border:0;padding:12px 14px;border-radius:12px;font-weight:900;background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff;cursor:pointer}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Edit Category</div>
            <div class="subtitle">Update the category details.</div>
        </div>
        <a class="btn" href="{{ route('admin.categories.index') }}">← Back</a>
    </div>

    <form class="card" method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')
        <div class="body">
            <div class="field">
                <label>Name</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required>
            </div>
            <div class="field">
                <label>Description</label>
                <textarea name="description" rows="5">{{ old('description', $category->description) }}</textarea>
            </div>
        </div>
        <div class="actions"><button class="submit" type="submit">Update Category</button></div>
    </form>
</div>
@endsection

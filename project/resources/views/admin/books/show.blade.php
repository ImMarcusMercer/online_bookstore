@extends('layout.main')
@section('title', 'View Book')

@push('styles')
<style>
    .admin-wrap{
        max-width: 900px;
        margin: 0 auto;
    }

    .page-header{
        display:flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 16px;
    }

    .page-title{
        font-size: 28px;
        font-weight: 900;
        color: #2b1b12;
        text-shadow: 0 1px 0 rgba(255,255,255,0.25);
        line-height: 1.1;
    }

    .page-subtitle{
        margin-top: 6px;
        font-size: 14px;
        color: rgba(43,27,18,0.75);
    }

    .card{
        background: rgba(255,255,255,0.90);
        border: 1px solid rgba(43,27,18,0.12);
        border-radius: 16px;
        box-shadow: 0 16px 45px rgba(0,0,0,0.18);
        overflow: hidden;
        backdrop-filter: blur(6px);
    }

    .card-head{
        padding: 14px 16px;
        border-bottom: 1px solid rgba(43,27,18,0.10);
        background: linear-gradient(135deg, rgba(255,255,255,0.70), rgba(255,255,255,0.92));
        display:flex;
        justify-content: space-between;
        align-items:center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .pill{
        display:inline-flex;
        align-items:center;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(59,34,23,0.08);
        border: 1px solid rgba(59,34,23,0.10);
        font-size: 13px;
        color: rgba(43,27,18,0.85);
        font-weight: 800;
    }

    .btn{
        padding: 10px 14px;
        border-radius: 12px;
        font-weight: 900;
        border: 0;
        cursor:pointer;
        text-decoration:none;
        transition: transform .08s ease, opacity .2s ease;
        display:inline-flex;
        align-items:center;
        gap: 8px;
        white-space: nowrap;
    }
    .btn:active{ transform: translateY(1px); }

    .btn-primary{
        background: linear-gradient(135deg, #3b2217, #5b3a27);
        color: #fff;
    }
    .btn-primary:hover{ opacity: .95; }

    .btn-ghost{
        background: rgba(255,255,255,0.75);
        color: #2b1b12;
        border: 1px solid rgba(43,27,18,0.15);
    }

    .card-body{
        padding: 16px;
    }

    .kv{
        display:grid;
        grid-template-columns: 170px 1fr;
        gap: 10px 14px;
        align-items: start;
    }

    .k{
        font-size: 13px;
        font-weight: 900;
        color: rgba(43,27,18,0.75);
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .v{
        font-size: 15px;
        font-weight: 700;
        color: #2b1b12;
    }

    .divider{
        margin: 14px 0;
        height: 1px;
        background: rgba(43,27,18,0.12);
    }

    .desc{
        font-size: 14px;
        color: rgba(43,27,18,0.85);
        line-height: 1.5;
        white-space: pre-wrap;
    }

    .cover-wrap{
        margin-top: 14px;
        display:flex;
        gap: 12px;
        align-items:flex-start;
        flex-wrap: wrap;
    }

    .cover{
        max-height: 220px;
        border-radius: 14px;
        border: 1px solid rgba(43,27,18,0.15);
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        background: #fff;
    }

    .actions{
        display:flex;
        justify-content: flex-end;
        gap: 10px;
        padding: 14px 16px;
        border-top: 1px solid rgba(43,27,18,0.10);
        background: rgba(255,255,255,0.92);
        flex-wrap: wrap;
    }

    @media (max-width: 780px){
        .kv{ grid-template-columns: 1fr; }
        .k{ margin-top: 8px; }
    }
</style>
@endpush

@section('content')
<div class="admin-wrap">

    <div class="page-header">
        <div>
            <div class="page-title">{{ $book->title }}</div>
            <div class="page-subtitle">View book details and cover image.</div>
        </div>

        <a class="btn btn-ghost" href="{{ route('admin.books.index') }}">← Back</a>
    </div>

    <div class="card">
        <div class="card-head">
            <span class="pill">{{ $book->category?->name ?? 'No Category' }}</span>
            <span class="pill">Stock: {{ $book->stock_quantity }}</span>
            <span class="pill">₱ {{ number_format($book->price, 2) }}</span>
        </div>

        <div class="card-body">
            <div class="kv">
                <div class="k">Author</div>
                <div class="v">{{ $book->author }}</div>

                <div class="k">ISBN</div>
                <div class="v">{{ $book->isbn }}</div>

                <div class="k">Category</div>
                <div class="v">{{ $book->category?->name ?? '—' }}</div>

                <div class="k">Price</div>
                <div class="v">{{ number_format($book->price, 2) }}</div>

                <div class="k">Stock</div>
                <div class="v">{{ $book->stock_quantity }}</div>
            </div>

            <div class="divider"></div>

            <div class="k" style="margin-bottom:8px;">Description</div>
            <div class="desc">
                {{ $book->description ?: '—' }}
            </div>

            @if ($book->cover_image)
                <div class="cover-wrap">
                    <img class="cover" src="{{ asset('storage/'.$book->cover_image) }}" alt="cover image">
                </div>
            @endif
        </div>

        <div class="actions">
            <a class="btn btn-ghost" href="{{ route('admin.books.index') }}">Back</a>
            <a class="btn btn-primary" href="{{ route('admin.books.edit', $book) }}">Edit</a>
        </div>
    </div>
</div>
@endsection
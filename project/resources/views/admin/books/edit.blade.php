@extends('layout.main')
@section('title', 'Edit Book')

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

    .card-body{ padding: 16px; }

    .grid{
        display:grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
    }

    .field{
        display:flex;
        flex-direction: column;
        gap: 6px;
    }

    .field label{
        font-size: 13px;
        font-weight: 900;
        color: rgba(43,27,18,0.85);
    }

    .field input,
    .field select,
    .field textarea{
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        border: 1px solid rgba(43,27,18,0.18);
        background: rgba(255,255,255,0.92);
        outline: none;
        font-size: 14px;
        transition: box-shadow .2s ease, border-color .2s ease;
    }

    .field textarea{
        min-height: 110px;
        resize: vertical;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus{
        border-color: rgba(59,34,23,0.40);
        box-shadow: 0 0 0 4px rgba(59,34,23,0.12);
    }

    .full{ grid-column: 1 / -1; }

    .preview{
        margin-top: 10px;
    }

    .preview img{
        max-height: 140px;
        border-radius: 12px;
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
    }

    .btn{
        padding: 10px 14px;
        border-radius: 12px;
        font-weight: 900;
        border: 0;
        cursor:pointer;
        text-decoration:none;
        transition: transform .08s ease, opacity .2s ease;
    }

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

    .errors{
        background: rgba(255,255,255,0.90);
        border: 1px solid rgba(239,68,68,0.30);
        color: #7f1d1d;
        padding: 12px 14px;
        border-radius: 14px;
        margin-bottom: 14px;
    }

    @media (max-width: 780px){
        .grid{ grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="admin-wrap">

    <div class="page-header">
        <div>
            <div class="page-title">Edit Book</div>
            <div class="page-subtitle">Update book details and inventory information.</div>
        </div>

        <a class="btn btn-ghost" href="{{ route('admin.books.index') }}">← Back</a>
    </div>

    @if ($errors->any())
        <div class="errors">
            <b>Please fix the following:</b>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-head">
            <span class="pill">Editing: {{ $book->title }}</span>
        </div>

        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="grid">

                    <div class="field full">
                        <label>Category</label>
                        <select name="category_id" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    @selected(old('category_id', $book->category_id) == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field full">
                        <label>Title</label>
                        <input type="text" name="title"
                               value="{{ old('title', $book->title) }}" required>
                    </div>

                    <div class="field">
                        <label>Author</label>
                        <input type="text" name="author"
                               value="{{ old('author', $book->author) }}" required>
                    </div>

                    <div class="field">
                        <label>ISBN</label>
                        <input type="text" name="isbn"
                               value="{{ old('isbn', $book->isbn) }}" required>
                    </div>

                    <div class="field">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price"
                               value="{{ old('price', $book->price) }}" required>
                    </div>

                    <div class="field">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock_quantity"
                               value="{{ old('stock_quantity', $book->stock_quantity) }}" required>
                    </div>

                    <div class="field full">
                        <label>Description</label>
                        <textarea name="description">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="field full">
                        <label>Cover Image</label>
                        <input type="file" name="cover_image" accept="image/*">

                        @if ($book->cover_image)
                            <div class="preview">
                                <img src="{{ asset('storage/'.$book->cover_image) }}" alt="cover">
                            </div>
                        @endif
                    </div>

                </div>
            </div>

            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.books.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Update Book</button>
            </div>
        </form>
    </div>
</div>
@endsection
@extends('layout.main')
@section('title', 'Add Book')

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
        gap: 8px;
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
        letter-spacing: 0.02em;
    }

    .field input,
    .field select,
    .field textarea{
        width: 100%;
        padding: 12px 12px;
        border-radius: 12px;
        border: 1px solid rgba(43,27,18,0.18);
        background: rgba(255,255,255,0.92);
        outline: none;
        color: #2b1b12;
        font-size: 14px;
        transition: box-shadow .2s ease, border-color .2s ease, transform .08s ease;
    }

    .field textarea{ min-height: 110px; resize: vertical; }

    .field input:focus,
    .field select:focus,
    .field textarea:focus{
        border-color: rgba(59,34,23,0.40);
        box-shadow: 0 0 0 4px rgba(59,34,23,0.12);
    }

    .full{ grid-column: 1 / -1; }

    .hint{
        font-size: 12px;
        color: rgba(43,27,18,0.70);
    }

    .preview{
        margin-top: 10px;
        display:flex;
        gap: 12px;
        align-items:center;
    }

    .preview img{
        max-height: 120px;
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
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap: 8px;
        border: 0;
        padding: 10px 14px;
        border-radius: 12px;
        font-weight: 900;
        cursor:pointer;
        text-decoration:none;
        transition: transform .08s ease, box-shadow .2s ease, opacity .2s ease;
        user-select:none;
        white-space: nowrap;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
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
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .errors{
        background: rgba(255,255,255,0.90);
        border: 1px solid rgba(239,68,68,0.30);
        color: #7f1d1d;
        padding: 12px 14px;
        border-radius: 14px;
        margin-bottom: 14px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.10);
    }
    .errors ul{ margin-left: 18px; }

    @media (max-width: 780px){
        .grid{ grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="admin-wrap">
    <div class="page-header">
        <div>
            <div class="page-title">Add Book</div>
            <div class="page-subtitle">Create a new book entry for your store.</div>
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
            <span class="pill">Book Details</span>
            <span class="hint">Fields marked required must be filled.</span>
        </div>

        <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body">
                <div class="grid">
                    <div class="field full">
                        <label>Category</label>
                        <select name="category_id" required>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field full">
                        <label>Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" required>
                    </div>

                    <div class="field">
                        <label>Author</label>
                        <input type="text" name="author" value="{{ old('author') }}" required>
                    </div>

                    <div class="field">
                        <label>ISBN</label>
                        <input type="text" name="isbn" value="{{ old('isbn') }}" required>
                    </div>

                    <div class="field">
                        <label>Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', 0) }}" required>
                    </div>

                    <div class="field">
                        <label>Stock Quantity</label>
                        <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}" required>
                    </div>

                    <div class="field full">
                        <label>Description</label>
                        <textarea name="description">{{ old('description') }}</textarea>
                    </div>

                    <div class="field full">
                        <label>Cover Image</label>
                        <input type="file" name="cover_image" accept="image/*">
                        <div class="hint">Max 2MB. JPG/PNG recommended.</div>

                        {{-- live preview (client-side) --}}
                        <div class="preview" id="previewWrap" style="display:none;">
                            <img id="previewImg" alt="cover preview">
                            <div class="hint">Preview</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="actions">
                <a class="btn btn-ghost" href="{{ route('admin.books.index') }}">Cancel</a>
                <button class="btn btn-primary" type="submit">Save Book</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const fileInput = document.querySelector('input[name="cover_image"]');
    const wrap = document.getElementById('previewWrap');
    const img = document.getElementById('previewImg');

    if (fileInput && wrap && img) {
        fileInput.addEventListener('change', (e) => {
            const file = e.target.files && e.target.files[0];
            if (!file) {
                wrap.style.display = 'none';
                img.src = '';
                return;
            }
            const url = URL.createObjectURL(file);
            img.src = url;
            wrap.style.display = 'flex';
        });
    }
</script>
@endpush
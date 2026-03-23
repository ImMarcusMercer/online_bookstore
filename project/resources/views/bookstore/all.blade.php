@extends('layout.main')

@section('title', 'All Books')

@push('styles')
<style>
    .wrap{ max-width: 1200px; margin: 0 auto; padding: 10px 0; }
    .page-head{ display:flex; justify-content: space-between; align-items:flex-start; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }
    .title{ font-size: 30px; font-weight: 900; color: #e4e4e4; text-shadow: 0 1px 0 rgba(255,255,255,0.25); line-height: 1.1; }
    .subtitle{ margin-top: 6px; font-size: 14px; color: rgba(255, 255, 255, 0.75); }
    .top-actions{ display:flex; gap: 10px; align-items:center; flex-wrap: wrap; }
    .pill{ display:inline-flex; align-items:center; padding: 8px 12px; border-radius: 999px; background: rgba(59,34,23,0.08); border: 1px solid rgba(255, 255, 255, 0.1); font-size: 13px; color: rgba(255, 255, 255, 0.85); font-weight: 800; }
    .btn{ display:inline-flex; align-items:center; justify-content:center; gap: 8px; border: 0; padding: 10px 14px; border-radius: 12px; font-weight: 900; cursor:pointer; text-decoration:none; transition: transform .08s ease, opacity .2s ease; user-select:none; white-space: nowrap; box-shadow: 0 10px 25px rgba(0,0,0,0.12); }
    .btn:active{ transform: translateY(1px); }
    .btn-primary{ background: linear-gradient(135deg, #3b2217, #5b3a27); color: #fff; }
    .btn-primary:hover{ opacity: .95; }
    .btn-ghost{ background: rgba(255,255,255,0.75); color: #2b1b12; border: 1px solid rgba(43,27,18,0.15); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
    .filters{ background: rgba(255,255,255,0.92); border: 1px solid rgba(43,27,18,0.12); border-radius: 18px; box-shadow: 0 16px 45px rgba(0,0,0,0.18); padding: 16px; margin-bottom: 16px; }
    .filters-top{ display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; margin-bottom:14px; }
    .filters-title{ font-size: 18px; font-weight: 900; color:#2b1b12; }
    .filters-subtitle{ margin-top:4px; font-size:13px; color:rgba(43,27,18,0.70); }
    .filters-grid{ display:grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px; }
    .field{ display:grid; gap:8px; }
    .field label{ font-size:12px; letter-spacing:0.06em; text-transform:uppercase; color:rgba(43,27,18,0.72); font-weight:900; }
    .input,.select{ width:100%; padding:11px 12px; border-radius: 12px; border: 1px solid rgba(43,27,18,0.16); background: #fff; color:#2b1b12; }
    .field-wide{ grid-column: span 2; }
    .filters-actions{ display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-top:14px; }
    .results-note{ font-size:13px; color:rgba(43,27,18,0.72); }
    .grid{ display:grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
    .card{ background: rgba(255,255,255,0.90); border: 1px solid rgba(43,27,18,0.12); border-radius: 16px; box-shadow: 0 16px 45px rgba(0,0,0,0.18); overflow: hidden; backdrop-filter: blur(6px); display:flex; flex-direction: column; min-height: 360px; }
    .cover{ height: 190px; background: rgba(0,0,0,0.08); display:flex; align-items:center; justify-content:center; overflow:hidden; }
    .cover img{ width: 100%; height: 100%; object-fit: cover; }
    .cover-fallback{ width: 100%; height: 100%; background: linear-gradient(135deg, rgba(59,34,23,0.35), rgba(59,34,23,0.10)); }
    .body{ padding: 12px 14px 10px; flex: 1; display:flex; flex-direction: column; gap: 8px; }
    .book-title{ font-size: 16px; font-weight: 900; color: #2b1b12; line-height: 1.2; }
    .meta{ font-size: 13px; color: rgba(43,27,18,0.72); }
    .row{ display:flex; justify-content: space-between; align-items:center; gap: 10px; flex-wrap: wrap; }
    .badge{ display:inline-flex; align-items:center; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 800; border: 1px solid rgba(43,27,18,0.15); background: rgba(59,34,23,0.06); color: rgba(43,27,18,0.85); white-space: nowrap; }
    .price{ font-weight: 900; color: #2b1b12; }
    .actions{ padding: 10px 14px 14px; display:flex; gap: 10px; flex-wrap: wrap; border-top: 1px solid rgba(43,27,18,0.10); background: rgba(255,255,255,0.92); }
    .btn-small{ padding: 9px 12px; border-radius: 12px; font-weight: 900; border: 0; cursor:pointer; text-decoration:none; transition: transform .08s ease, opacity .2s ease; display:inline-flex; align-items:center; gap: 8px; white-space: nowrap; }
    .pagination-wrap{ margin-top: 16px; background: rgba(255,255,255,0.85); border: 1px solid rgba(43,27,18,0.10); border-radius: 16px; padding: 12px 14px; box-shadow: 0 10px 25px rgba(0,0,0,0.10); }
    .modal-backdrop{ position: fixed; inset: 0; background: rgba(0,0,0,0.55); display:none; align-items:center; justify-content:center; padding: 16px; z-index: 9999; }
    .modal{ width: min(820px, 100%); background: rgba(255,255,255,0.95); border: 1px solid rgba(43,27,18,0.15); border-radius: 16px; box-shadow: 0 20px 60px rgba(0,0,0,0.35); overflow: hidden; }
    .modal-head{ padding: 14px 16px; display:flex; justify-content: space-between; align-items:center; gap: 10px; border-bottom: 1px solid rgba(43,27,18,0.12); background: linear-gradient(135deg, rgba(255,255,255,0.70), rgba(255,255,255,0.92)); }
    .modal-title{ font-weight: 900; color:#2b1b12; }
    .modal-close{ border: 0; background: rgba(43,27,18,0.06); border: 1px solid rgba(43,27,18,0.12); padding: 8px 12px; border-radius: 12px; cursor:pointer; font-weight: 900; color:#2b1b12; }
    .modal-body{ padding: 16px; display:grid; grid-template-columns: 220px 1fr; gap: 14px; }
    .modal-cover{ width: 100%; height: 300px; border-radius: 14px; overflow:hidden; border: 1px solid rgba(43,27,18,0.15); background: rgba(0,0,0,0.06); }
    .modal-cover img{ width:100%; height:100%; object-fit: cover; }
    .modal-k{ font-size: 12px; font-weight: 900; letter-spacing: 0.08em; text-transform: uppercase; color: rgba(43,27,18,0.70); }
    .modal-v{ font-size: 14px; font-weight: 700; color:#2b1b12; margin-bottom: 10px; }
    .modal-desc{ white-space: pre-wrap; color: rgba(43,27,18,0.85); line-height: 1.5; }
    @media (max-width: 1100px){ .grid{ grid-template-columns: repeat(3, minmax(0, 1fr)); } .filters-grid{ grid-template-columns: repeat(3, minmax(0,1fr)); } }
    @media (max-width: 820px){ .grid{ grid-template-columns: repeat(2, minmax(0, 1fr)); } .modal-body{ grid-template-columns: 1fr; } .modal-cover{ height: 240px; } .filters-grid{ grid-template-columns: 1fr 1fr; } .field-wide{ grid-column: span 2; } }
    @media (max-width: 520px){ .grid{ grid-template-columns: 1fr; } .filters-grid{ grid-template-columns: 1fr; } .field-wide{ grid-column: span 1; } }
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="page-head">
        <div>
            <div class="title">All Books</div>
            <div class="subtitle">Browse available books, then narrow the list with category, price range, stock, and sorting filters.</div>
        </div>

        <div class="top-actions">
            <span class="pill">Results: {{ method_exists($books, 'total') ? $books->total() : count($books) }}</span>
            <span class="pill">Active filters: {{ $activeFilterCount }}</span>

            @auth
                <a class="btn btn-ghost" href="{{ route('home') }}">Back to Home</a>
                <a class="btn btn-ghost" href="{{ route('cart.index') }}">Cart</a>
            @endauth
        </div>
    </div>

    <form class="filters" method="GET" action="{{ route('books.index') }}">
        <div class="filters-top">
            <div>
                <div class="filters-title">Find books faster</div>
                <div class="filters-subtitle">Use one or more filters, then clear them anytime.</div>
            </div>
            <div class="top-actions">
                <button class="btn btn-primary" type="submit">Apply Filters</button>
                <a class="btn btn-ghost" href="{{ route('books.index') }}">Reset</a>
            </div>
        </div>

        <div class="filters-grid">
            <div class="field field-wide">
                <label for="search">Search</label>
                <input class="input" id="search" name="search" type="text" value="{{ request('search') }}" placeholder="Title, author, or ISBN">
            </div>

            <div class="field">
                <label for="category">Category</label>
                <select class="select" id="category" name="category">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="min_price">Min price</label>
                <input class="input" id="min_price" name="min_price" type="number" min="0" step="0.01" value="{{ request('min_price') }}" placeholder="0.00">
            </div>

            <div class="field">
                <label for="max_price">Max price</label>
                <input class="input" id="max_price" name="max_price" type="number" min="0" step="0.01" value="{{ request('max_price') }}" placeholder="9999.99">
            </div>

            <div class="field">
                <label for="sort">Sort by</label>
                <select class="select" id="sort" name="sort">
                    <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest first</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: low to high</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: high to low</option>
                    <option value="title_asc" @selected(request('sort') === 'title_asc')>Title: A to Z</option>
                    <option value="title_desc" @selected(request('sort') === 'title_desc')>Title: Z to A</option>
                    <option value="rating_desc" @selected(request('sort') === 'rating_desc')>Highest rated</option>
                    <option value="stock_desc" @selected(request('sort') === 'stock_desc')>Most stock</option>
                </select>
            </div>
        </div>

        <div class="filters-actions">
            <label class="pill" style="background:rgba(59,34,23,0.06); color:#2b1b12; border-color:rgba(43,27,18,0.12);">
                <input type="checkbox" name="in_stock" value="1" {{ request()->boolean('in_stock') ? 'checked' : '' }} style="margin-right:8px; accent-color:#3b2217;">
                In-stock only
            </label>
            <div class="results-note">Showing {{ $books->count() }} book(s) on this page.</div>
        </div>
    </form>

    <div class="grid">
        @forelse ($books as $book)
            <div class="card">
                <div class="cover">
                    @if ($book->cover_image)
                        <img src="{{ asset('storage/'.$book->cover_image) }}" alt="cover">
                    @else
                        <div class="cover-fallback"></div>
                    @endif
                </div>

                <div class="body">
                    <div class="book-title">{{ $book->title }}</div>
                    <div class="meta">{{ $book->author }}</div>

                    <div class="row">
                        <span class="badge">{{ $book->category?->name ?? '—' }}</span>
                        <span class="price">₱ {{ number_format((float) $book->price, 2) }}</span>
                    </div>

                    <div class="row">
                        <span class="badge">Stock: {{ $book->stock_quantity }}</span>
                        <span class="badge">Rating: {{ number_format((float) $book->average_rating, 1) }}/5</span>
                    </div>

                    <div class="row">
                        <button
                            class="btn-small btn-ghost"
                            type="button"
                            onclick="openDetails(this)"
                            data-title="{{ e($book->title) }}"
                            data-author="{{ e($book->author) }}"
                            data-category="{{ e($book->category?->name ?? '—') }}"
                            data-isbn="{{ e($book->isbn) }}"
                            data-price="{{ number_format((float) $book->price, 2) }}"
                            data-stock="{{ e($book->stock_quantity) }}"
                            data-desc="{{ e($book->description ?? '') }}"
                            data-cover="{{ $book->cover_image ? asset('storage/'.$book->cover_image) : '' }}"
                        >
                            Details
                        </button>
                    </div>
                </div>

                <div class="actions">
                    @auth
                        <form action="{{ route('cart.add', $book) }}" method="POST" style="display:inline-flex; gap:10px; align-items:center;">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button class="btn-small btn-primary" type="submit" @disabled($book->stock_quantity < 1)>
                                {{ $book->stock_quantity < 1 ? 'Out of Stock' : 'Add to Cart' }}
                            </button>
                        </form>
                    @else
                        <a class="btn-small btn-primary" href="{{ route('login') }}">Login to Add</a>
                    @endauth
                </div>
            </div>
        @empty
            <div class="card" style="grid-column: 1 / -1;">
                <div class="body">
                    <div class="book-title">No books found</div>
                    <div class="meta">Try adjusting your filters or reset the search.</div>
                </div>
            </div>
        @endforelse
    </div>

    @if (method_exists($books, 'links'))
        <div class="pagination-wrap">
            {{ $books->links() }}
        </div>
    @endif
</div>

<div class="modal-backdrop" id="detailsModal">
    <div class="modal" role="dialog" aria-modal="true">
        <div class="modal-head">
            <div class="modal-title" id="mTitle">Book Details</div>
            <button class="modal-close" type="button" onclick="closeDetails()">Close</button>
        </div>

        <div class="modal-body">
            <div class="modal-cover">
                <img id="mCover" alt="cover">
            </div>

            <div>
                <div class="modal-k">Author</div>
                <div class="modal-v" id="mAuthor"></div>

                <div class="modal-k">Category</div>
                <div class="modal-v" id="mCategory"></div>

                <div class="modal-k">ISBN</div>
                <div class="modal-v" id="mIsbn"></div>

                <div class="modal-k">Price</div>
                <div class="modal-v" id="mPrice"></div>

                <div class="modal-k">Stock</div>
                <div class="modal-v" id="mStock"></div>

                <div class="modal-k">Description</div>
                <div class="modal-desc" id="mDesc"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = document.getElementById('detailsModal');

    function openDetails(btn){
        const d = btn.dataset;

        document.getElementById('mTitle').textContent = d.title || 'Book Details';
        document.getElementById('mAuthor').textContent = d.author || '—';
        document.getElementById('mCategory').textContent = d.category || '—';
        document.getElementById('mIsbn').textContent = d.isbn || '—';
        document.getElementById('mPrice').textContent = d.price || '0.00';
        document.getElementById('mStock').textContent = d.stock || '0';

        const desc = (d.desc || '').trim();
        document.getElementById('mDesc').textContent = desc.length ? desc : '—';

        const cover = document.getElementById('mCover');
        if (d.cover) cover.src = d.cover;
        else cover.removeAttribute('src');

        modal.style.display = 'flex';
    }

    function closeDetails(){
        modal.style.display = 'none';
    }

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeDetails();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.style.display === 'flex') closeDetails();
    });
</script>
@endpush

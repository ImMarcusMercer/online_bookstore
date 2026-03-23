@extends('layout.main')

@section('title', 'Home')

@push('styles')
<style>
    .wrap{max-width:1280px;margin:0 auto}
    .hero{display:grid;grid-template-columns:360px 1fr;gap:16px}
    .card{background:rgba(255,255,255,.92);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}
    .selected{padding:18px;display:flex;flex-direction:column;gap:14px}
    .cover{width:100%;height:420px;object-fit:cover;border-radius:16px;background:linear-gradient(135deg, rgba(59,34,23,.35), rgba(59,34,23,.12))}
    .title{font-size:28px;font-weight:900;color:#2b1b12;line-height:1.15}
    .author{color:rgba(43,27,18,.72);font-weight:700}
    .rating{font-size:18px;color:#d97706}
    .desc{font-size:14px;line-height:1.6;color:rgba(43,27,18,.82)}
    .actions{display:flex;gap:10px;flex-wrap:wrap}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;border:0;cursor:pointer;text-decoration:none}
    .btn-primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}
    .btn-ghost{background:rgba(255,255,255,.78);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .notice{font-size:12px;color:#7f1d1d;font-weight:800}

    .right{display:grid;gap:16px}
    .section-head{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);background:linear-gradient(135deg, rgba(255,255,255,.7), rgba(255,255,255,.92));display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
    .section-title{font-size:20px;font-weight:900;color:#2b1b12}
    .section-subtitle{font-size:13px;color:rgba(43,27,18,.7)}
    .shelf{padding:16px;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
    .book-card{border-radius:16px;overflow:hidden;background:#fafaf9;border:1px solid rgba(43,27,18,.08);cursor:pointer;transition:transform .12s ease, box-shadow .2s ease}
    .book-card:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(0,0,0,.12)}
    .book-card img,.book-fallback{width:100%;height:180px;object-fit:cover;background:linear-gradient(135deg, rgba(59,34,23,.35), rgba(59,34,23,.12))}
    .book-body{padding:12px}
    .book-title{font-size:15px;font-weight:900;color:#2b1b12;line-height:1.2}
    .book-meta{margin-top:6px;font-size:13px;color:rgba(43,27,18,.72)}
    .book-price{margin-top:8px;font-weight:900;color:#2b1b12}
    .lower{display:grid;grid-template-columns:1fr 1fr;gap:16px}
    .details,.reviews{padding:16px}
    .kv{display:grid;grid-template-columns:110px 1fr;gap:10px 12px}
    .k{font-size:12px;text-transform:uppercase;letter-spacing:.08em;font-weight:900;color:rgba(43,27,18,.65)}
    .v{font-size:14px;color:#2b1b12;font-weight:700}
    .review-list{display:grid;gap:10px;max-height:320px;overflow:auto;padding-right:4px}
    .review-item{padding:12px 14px;border-radius:14px;background:#fafaf9;border:1px solid rgba(43,27,18,.08)}
    .review-name{font-weight:900;color:#2b1b12}.review-meta{font-size:13px;color:#d97706;margin-top:4px}.review-text{font-size:14px;color:rgba(43,27,18,.76);margin-top:6px;line-height:1.5}
    .review-form{display:grid;gap:10px;margin-top:14px;border-top:1px solid rgba(43,27,18,.1);padding-top:14px}
    .review-form select,.review-form textarea{width:100%;padding:10px 12px;border-radius:12px;border:1px solid rgba(43,27,18,.18)}
    .review-form textarea{min-height:90px;resize:vertical}
    @media (max-width: 1100px){.hero{grid-template-columns:1fr}.shelf{grid-template-columns:repeat(3,minmax(0,1fr))}}
    @media (max-width: 820px){.lower{grid-template-columns:1fr}.shelf{grid-template-columns:repeat(2,minmax(0,1fr))}}
    @media (max-width: 560px){.shelf{grid-template-columns:1fr}.kv{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    @if($books->isEmpty())
        <div class="card" style="padding:24px;">
            <div class="title">No books available yet</div>
            <p class="desc" style="margin-top:8px;">Add books from the admin panel to populate the storefront.</p>
        </div>
    @else
        <div class="hero">
            <div class="card selected">
                @if($selectedBook->cover_image)
                    <img id="selected-cover" class="cover" src="{{ asset('storage/' . $selectedBook->cover_image) }}" alt="{{ $selectedBook->title }}">
                @else
                    <div id="selected-cover" class="cover"></div>
                @endif

                <div>
                    <div id="selected-title" class="title">{{ $selectedBook->title }}</div>
                    <div id="selected-author" class="author">by {{ $selectedBook->author }}</div>
                    @php $avg = round($selectedBook->reviews->avg('rating') ?? 0, 1); @endphp
                    <div id="selected-rating" class="rating">
                        {{ str_repeat('⭐', (int) floor($avg)) }}{{ str_repeat('☆', 5 - (int) floor($avg)) }} <span style="color:#2b1b12;font-size:14px;">({{ $avg }})</span>
                    </div>
                </div>

                <div id="selected-description" class="desc">{{ $selectedBook->description ?: 'No description provided.' }}</div>

                <div class="actions">
                    @auth
                        @if(auth()->user()->hasVerifiedEmail())
                            <form method="POST" action="{{ route('orders.store') }}" id="addToBookListForm">
                                @csrf
                                <input type="hidden" name="book_id" value="{{ $selectedBook->id }}">
                                <button type="submit" class="btn btn-primary">Add to Book List</button>
                            </form>
                        @else
                            <a class="btn btn-ghost" href="{{ route('verification.notice') }}">Verify Email to Order</a>
                        @endif
                    @else
                        <a class="btn btn-primary" href="{{ route('login') }}">Sign In to Order</a>
                    @endauth
                    <a class="btn btn-ghost" href="{{ route('books.index') }}">View All Books</a>
                </div>

                @auth
                    @if(!auth()->user()->hasVerifiedEmail())
                        <div class="notice">Email verification is required before ordering and reviewing books.</div>
                    @endif
                @endauth
            </div>

            <div class="right">
                <div class="card">
                    <div class="section-head">
                        <div>
                            <div class="section-title">Latest Books</div>
                            <div class="section-subtitle">Click a book card to preview it on the left.</div>
                        </div>
                        <a class="btn btn-ghost" href="{{ route('books.index') }}">Browse Full Catalog</a>
                    </div>
                    <div class="shelf">
                        @foreach($books as $book)
                            <div class="book-card"
                                 data-book-id="{{ $book->id }}"
                                 data-title="{{ $book->title }}"
                                 data-author="{{ $book->author }}"
                                 data-rating="{{ round($book->reviews->avg('rating') ?? 0, 1) }}"
                                 data-description="{{ $book->description === 'null' ? '' : e($book->description) }}"
                                 data-image="{{ $book->cover_image ? asset('storage/' . $book->cover_image) : '' }}"
                                 data-category="{{ $book->category?->name }}"
                                 data-isbn="{{ $book->isbn }}"
                                 data-price="{{ number_format($book->price, 2) }}"
                                 data-stock="{{ $book->stock_quantity }}">
                                @if($book->cover_image)
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" alt="{{ $book->title }}">
                                @else
                                    <div class="book-fallback"></div>
                                @endif
                                <div class="book-body">
                                    <div class="book-title">{{ $book->title }}</div>
                                    <div class="book-meta">by {{ $book->author }}</div>
                                    <div class="book-price">₱ {{ number_format($book->price, 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="lower">
                    <div class="card details">
                        <div class="section-title" style="margin-bottom:14px;">Book Details</div>
                        <div class="kv">
                            <div class="k">Category</div><div id="detail-category" class="v">{{ $selectedBook->category?->name ?? 'No category' }}</div>
                            <div class="k">ISBN</div><div id="detail-isbn" class="v">{{ $selectedBook->isbn }}</div>
                            <div class="k">Price</div><div id="detail-price" class="v">₱ {{ number_format($selectedBook->price, 2) }}</div>
                            <div class="k">Stock</div><div id="detail-stock" class="v">{{ $selectedBook->stock_quantity }}</div>
                        </div>
                    </div>

                    <div class="card reviews">
                        <div class="section-title">User Reviews</div>
                        <div id="reviewsList" class="review-list" style="margin-top:14px;">
                            @forelse($selectedBook->reviews as $review)
                                <div class="review-item">
                                    <div class="review-name">{{ $review->user->name }}</div>
                                    <div class="review-meta">{{ str_repeat('⭐', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</div>
                                    <div class="review-text">{{ $review->comment ?: 'No comment provided.' }}</div>
                                </div>
                            @empty
                                <div class="review-item"><div class="review-name">No reviews yet</div></div>
                            @endforelse
                        </div>

                        @auth
                            @if(auth()->user()->hasVerifiedEmail())
                                <form class="review-form" id="reviewForm" method="POST" action="{{ route('reviews.store', $selectedBook->id) }}">
                                    @csrf
                                    <div>
                                        <label style="font-weight:900;display:block;margin-bottom:8px;">Rating</label>
                                        <select name="rating" required>
                                            @for($i=5;$i>=1;$i--)
                                                <option value="{{ $i }}">{{ $i }} Stars</option>
                                            @endfor
                                        </select>
                                    </div>
                                    <div>
                                        <label style="font-weight:900;display:block;margin-bottom:8px;">Comment</label>
                                        <textarea name="comment" placeholder="Share your thoughts on this book..."></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Post Review</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    const selectedTitle = document.getElementById('selected-title');
    const selectedAuthor = document.getElementById('selected-author');
    const selectedRating = document.getElementById('selected-rating');
    const selectedDescription = document.getElementById('selected-description');
    const selectedCover = document.getElementById('selected-cover');
    const addToBookListForm = document.getElementById('addToBookListForm');
    const detailCategory = document.getElementById('detail-category');
    const detailIsbn = document.getElementById('detail-isbn');
    const detailPrice = document.getElementById('detail-price');
    const detailStock = document.getElementById('detail-stock');

    document.querySelectorAll('.book-card').forEach(card => {
        card.addEventListener('click', async () => {
            const d = card.dataset;
            selectedTitle.textContent = d.title || 'Untitled';
            selectedAuthor.textContent = `by ${d.author || 'Unknown author'}`;
            selectedDescription.textContent = d.description || 'No description provided.';
            detailCategory.textContent = d.category || 'No category';
            detailIsbn.textContent = d.isbn || 'N/A';
            detailPrice.textContent = `₱ ${d.price || '0.00'}`;
            detailStock.textContent = d.stock || '0';

            const rating = parseFloat(d.rating || '0');
            const fullStars = Math.floor(rating);
            selectedRating.innerHTML = `${'⭐'.repeat(fullStars)}${'☆'.repeat(5 - fullStars)} <span style="color:#2b1b12;font-size:14px;">(${rating})</span>`;

            if (selectedCover && d.image) {
                if (selectedCover.tagName === 'IMG') {
                    selectedCover.src = d.image;
                    selectedCover.alt = d.title || 'book cover';
                } else {
                    selectedCover.style.backgroundImage = `url(${d.image})`;
                    selectedCover.style.backgroundSize = 'cover';
                    selectedCover.style.backgroundPosition = 'center';
                }
            }

            if (addToBookListForm) {
                const input = addToBookListForm.querySelector('input[name="book_id"]');
                if (input) input.value = d.bookId;
            }

            const form = document.getElementById('reviewForm');
            if (form) form.action = `/books/${d.bookId}/reviews`;

            try {
                const response = await fetch(`/books/${d.bookId}/reviews`);
                const data = await response.json();
                updateReviews(data.reviews || []);
            } catch (error) {
                console.error('Error loading reviews:', error);
            }
        });
    });

    function updateReviews(reviews) {
        const list = document.getElementById('reviewsList');
        if (!list) return;

        if (!reviews.length) {
            list.innerHTML = '<div class="review-item"><div class="review-name">No reviews yet</div></div>';
            return;
        }

        list.innerHTML = reviews.map(review => `
            <div class="review-item">
                <div class="review-name">${escapeHtml(review.user_name)}</div>
                <div class="review-meta">${'⭐'.repeat(review.rating)}${'☆'.repeat(5 - review.rating)}</div>
                <div class="review-text">${escapeHtml(review.comment || '')}</div>
            </div>
        `).join('');
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replaceAll('&', '&amp;')
            .replaceAll('<', '&lt;')
            .replaceAll('>', '&gt;')
            .replaceAll('"', '&quot;')
            .replaceAll("'", '&#039;');
    }
</script>
@endpush

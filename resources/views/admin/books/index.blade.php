@extends('layout.main')

@section('title', 'Admin - Books')

@push('styles')
<style>
    .admin-wrap{
        max-width: 1100px;
        margin: 0 auto;
    }

    .admin-header{
        display:flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }

    .admin-title{
        font-size: 28px;
        font-weight: 800;
        letter-spacing: 0.2px;
        color: #2b1b12;
        text-shadow: 0 1px 0 rgba(255,255,255,0.25);
    }

    .admin-subtitle{
        margin-top: 4px;
        font-size: 14px;
        color: rgba(43,27,18,0.75);
    }

    .btn{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap: 8px;
        border: 0;
        padding: 10px 14px;
        border-radius: 10px;
        font-weight: 700;
        cursor:pointer;
        text-decoration:none;
        transition: transform .08s ease, box-shadow .2s ease, opacity .2s ease;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        user-select:none;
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
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    }

    .card{
        background: rgba(255,255,255,0.88);
        border: 1px solid rgba(43,27,18,0.12);
        border-radius: 16px;
        box-shadow: 0 16px 45px rgba(0,0,0,0.18);
        overflow: hidden;
        backdrop-filter: blur(6px);
    }

    .table-toolbar{
        display:flex;
        justify-content: space-between;
        align-items:center;
        gap: 12px;
        padding: 14px 16px;
        border-bottom: 1px solid rgba(43,27,18,0.10);
        background: linear-gradient(135deg, rgba(255,255,255,0.70), rgba(255,255,255,0.90));
    }

    .toolbar-left{
        display:flex;
        align-items:center;
        gap: 10px;
        flex-wrap: wrap;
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
        font-weight: 700;
    }

    .search{
        display:flex;
        align-items:center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(255,255,255,0.85);
        border: 1px solid rgba(43,27,18,0.15);
    }

    .search input{
        border: 0;
        outline: none;
        background: transparent;
        min-width: 220px;
        font-size: 14px;
        color: #2b1b12;
    }

    .table-wrap{
        width: 100%;
        overflow-x: auto;
    }

    table.admin-table{
        width: 100%;
        border-collapse: collapse;
        min-width: 860px;
    }

    table.admin-table thead th{
        text-align: left;
        font-size: 12px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 14px 16px;
        background: rgba(59,34,23,0.08);
        color: rgba(43,27,18,0.85);
        border-bottom: 1px solid rgba(43,27,18,0.12);
    }

    table.admin-table tbody td{
        padding: 14px 16px;
        border-bottom: 1px solid rgba(43,27,18,0.10);
        color: #2b1b12;
        vertical-align: middle;
        background: rgba(255,255,255,0.92);
    }

    table.admin-table tbody tr:hover td{
        background: rgba(255,255,255,0.98);
    }

    .book-title{
        font-weight: 800;
        color: #2b1b12;
        margin-bottom: 2px;
    }

    .book-meta{
        font-size: 13px;
        color: rgba(43,27,18,0.70);
    }

    .badge{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 800;
        border: 1px solid rgba(43,27,18,0.15);
        background: rgba(59,34,23,0.06);
        color: rgba(43,27,18,0.85);
        white-space: nowrap;
    }

    .price{
        font-weight: 900;
    }

    .actions{
        display:flex;
        align-items:center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .link{
        text-decoration:none;
        font-weight: 800;
        color: #3b2217;
        padding: 8px 10px;
        border-radius: 10px;
        background: rgba(59,34,23,0.06);
        border: 1px solid rgba(59,34,23,0.12);
        transition: opacity .2s ease, transform .08s ease;
    }
    .link:hover{ opacity: .9; }
    .link:active{ transform: translateY(1px); }

    .danger{
        background: rgba(239,68,68,0.10);
        border: 1px solid rgba(239,68,68,0.25);
        color: #7f1d1d;
    }

    .danger-btn{
        border: 0;
        cursor: pointer;
        padding: 8px 10px;
        border-radius: 10px;
        font-weight: 900;
        background: rgba(239,68,68,0.10);
        border: 1px solid rgba(239,68,68,0.25);
        color: #7f1d1d;
        transition: transform .08s ease, opacity .2s ease;
    }
    .danger-btn:hover{ opacity: .9; }
    .danger-btn:active{ transform: translateY(1px); }

    .pagination-wrap{
        padding: 14px 16px;
        background: rgba(255,255,255,0.90);
    }

    .empty{
        padding: 40px 16px;
        text-align: center;
        color: rgba(43,27,18,0.75);
    }

    .empty h3{
        font-size: 18px;
        margin-bottom: 8px;
        color: #2b1b12;
    }
</style>
@endpush

@section('content')
<div class="admin-wrap">
    <div class="admin-header">
        <div>
            <div class="admin-title">Books</div>
            <div class="admin-subtitle">Manage inventory, pricing, and categories.</div>
        </div>

        <a class="btn btn-primary" href="{{ route('admin.books.create') }}">
            + Add Book
        </a>
    </div>

    <div class="card">
        <div class="table-toolbar">
            <div class="toolbar-left">
                <div class="pill">
                    Total: {{ method_exists($books, 'total') ? $books->total() : count($books) }}
                </div>

                {{-- Optional: frontend-only search (no backend needed) --}}
                <div class="search">
                    <span style="font-weight:900; opacity:.7;">Search</span>
                    <input id="bookSearch" type="text" placeholder="Title / author / category..." />
                </div>
            </div>

            <a class="btn btn-ghost" href="{{ route('admin.dashboard') }}">Dashboard</a>
        </div>

        <div class="table-wrap">
            <table class="admin-table" id="booksTable">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th style="width: 260px;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($books as $book)
                        <tr>
                            <td>
                                <div class="book-title">{{ $book->title }}</div>
                                <div class="book-meta">{{ $book->author }}</div>
                            </td>

                            <td>
                                <span class="badge">{{ $book->category?->name ?? '—' }}</span>
                            </td>

                            <td class="price">
                                ₱ {{ number_format($book->price, 2) }}
                            </td>

                            <td>
                                <span class="badge">{{ $book->stock_quantity }}</span>
                            </td>

                            <td>
                                <div class="actions">
                                    <a class="link" href="{{ route('admin.books.show', $book) }}">View</a>
                                    <a class="link" href="{{ route('admin.books.edit', $book) }}">Edit</a>

                                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST" style="display:inline"
                                          onsubmit="return confirm('Delete this book?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="danger-btn" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <h3>No books yet</h3>
                                    <p>Add your first book to start managing inventory.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $books->links() }}
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // frontend-only search (filters rows)
    const input = document.getElementById('bookSearch');
    const table = document.getElementById('booksTable');
    if (input && table) {
        input.addEventListener('input', () => {
            const q = input.value.toLowerCase().trim();
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(q) ? '' : 'none';
            });
        });
    }
</script>
@endpush

@extends('layout.main')

@section('content')
<style>
    /* Scope admin styles to avoid bleeding into the main layout */
    .admin-container {
        display: flex;
        height: 80vh; /* Fits within your layout's main area */
        background: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        color: #333;
    }

    /* Sidebar */
    .admin-sidebar {
        width: 240px;
        background: #2d2d2d;
        color: white;
        display: flex;
        flex-direction: column;
        padding: 20px 0;
    }

    .sidebar-nav {
        list-style: none;
        padding: 0;
        margin-top: 20px;
    }

    .sidebar-nav li a {
        display: block;
        padding: 12px 25px;
        color: #bbb;
        text-decoration: none;
        transition: 0.3s;
    }

    .sidebar-nav li.active a, .sidebar-nav li a:hover {
        background: #2563eb;
        color: white;
    }

    /* Main Workspace */
    .admin-workspace {
        flex: 1;
        padding: 30px;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }

    .admin-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .btn-add-book {
        background: #10b981;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
    }

    /* Stats Grid */
    .admin-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: #f9fafb;
        padding: 20px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
    }

    .stat-card h4 { color: #6b7280; font-size: 12px; text-transform: uppercase; margin-bottom: 5px; }
    .stat-card p { font-size: 24px; font-weight: bold; color: #111827; }

    /* Table */
    .table-responsive {
        background: white;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        flex: 1;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f3f4f6;
        padding: 12px 15px;
        text-align: left;
        font-size: 13px;
        color: #4b5563;
    }

    td {
        padding: 12px 15px;
        border-top: 1px solid #f3f4f6;
        font-size: 14px;
    }

    .action-links {
        display: flex;
        gap: 10px;
    }

    .edit-link { color: #2563eb; text-decoration: none; }
    .delete-btn { color: #ef4444; border: none; background: none; cursor: pointer; padding: 0; }
</style>

<div class="admin-container">
    <aside class="admin-sidebar">
        <ul class="sidebar-nav">
            <li class="active"><a href="#">Dashboard</a></li>
            <li><a href="#">Books Inventory</a></li>
            <li><a href="#">Users</a></li>
            <li><a href="#">Reviews</a></li>
            <li><a href="#">Settings</a></li>
        </ul>
    </aside>

    <div class="admin-workspace">
        <div class="admin-header">
            <h2>Admin Dashboard</h2>
            <a href="#" class="btn-add-book">+ Add New Book</a>
        </div>

        <div class="admin-stats">
            <div class="stat-card">
                <h4>Total Books</h4>
                <p>{{ $books->count() }}</p>
            </div>
            <div class="stat-card">
                <h4>Reviews</h4>
                <p>12</p>
            </div>
            <div class="stat-card">
                <h4>System Status</h4>
                <p style="color: #10b981;">Active</p>
            </div>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Avg Rating</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                    <tr>
                        <td>#{{ $book->id }}</td>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->author }}</td>
                        <td>⭐ {{ round($book->reviews->avg('rating'), 1) ?: 'N/A' }}</td>
                        <td class="action-links">
                            <a href="#" class="edit-link">Edit</a>
                            <form action="{{ route('admin.delete', $book) }}" method="POST" onsubmit="return confirm('Delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
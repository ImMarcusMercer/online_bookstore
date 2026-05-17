@extends('layout.main')

@section('title', 'User Management')

@push('styles')
<style>
    .wrap{max-width:1280px;margin:0 auto}
    .head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:18px}
    .title{font-size:32px;font-weight:900;color:#f5f5f4}
    .subtitle{margin-top:6px;font-size:14px;color:rgba(255,255,255,.78)}
    .toolbar,.filters{display:flex;gap:10px;flex-wrap:wrap}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;border:none;cursor:pointer}
    .btn-primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}
    .btn-ghost{background:rgba(255,255,255,.86);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .card{background:rgba(255,255,255,.95);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}
    .card-body{padding:16px}
    .filters{margin-bottom:14px}
    input,select{height:42px;padding:0 12px;border-radius:12px;border:1px solid rgba(43,27,18,.18);background:#fff;color:#2b1b12}
    table{width:100%;border-collapse:collapse}
    thead th{padding:14px 16px;text-align:left;font-size:12px;text-transform:uppercase;letter-spacing:.08em;color:rgba(43,27,18,.64);border-bottom:1px solid rgba(43,27,18,.1)}
    tbody td{padding:16px;border-bottom:1px solid rgba(43,27,18,.08);vertical-align:top;color:#2b1b12}
    tbody tr:hover{background:#fafaf9}
    .meta{font-size:13px;color:rgba(43,27,18,.72);margin-top:4px}
    .pill{display:inline-flex;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:900;background:rgba(59,34,23,.08);border:1px solid rgba(59,34,23,.12);color:#2b1b12;margin-right:8px}
    .actions{display:flex;gap:8px;flex-wrap:wrap}
    .link-btn{display:inline-flex;align-items:center;justify-content:center;padding:8px 12px;border-radius:10px;text-decoration:none;font-weight:800;border:1px solid rgba(43,27,18,.12);background:#fff;color:#2b1b12}
    .danger{background:#7f1d1d;color:#fff;border-color:#7f1d1d}
    .pagination{padding:16px}
    .empty{padding:24px;color:rgba(43,27,18,.72);font-weight:700}
    @media (max-width:900px){table,thead,tbody,th,td,tr{display:block} thead{display:none} tbody td{padding:12px 16px} tbody tr{border-bottom:1px solid rgba(43,27,18,.08)}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">User Management</div>
            <div class="subtitle">Create, update, review, and remove bookstore accounts from the admin side.</div>
        </div>
        <div class="toolbar">
            <a class="btn btn-ghost" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="btn btn-primary" href="{{ route('admin.users.create') }}">+ Add User</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form class="filters" method="GET" action="{{ route('admin.users.index') }}">
                <input type="text" name="search" placeholder="Search by name or email" value="{{ request('search') }}">
                <select name="role">
                    <option value="">All Roles</option>
                    <option value="admin" @selected(request('role') === 'admin')>Administrators</option>
                    <option value="customer" @selected(request('role') === 'customer')>Customers</option>
                </select>
                <select name="verification">
                    <option value="">All Verification States</option>
                    <option value="verified" @selected(request('verification') === 'verified')>Verified</option>
                    <option value="unverified" @selected(request('verification') === 'unverified')>Unverified</option>
                </select>
                <button type="submit" class="btn btn-primary">Apply</button>
                <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">Reset</a>
            </form>

            @if($users->count())
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Role</th>
                            <th>Verification</th>
                            <th>Activity</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <div style="font-weight:900;">{{ $user->name }}</div>
                                    <div class="meta">{{ $user->email }}</div>
                                    <div class="meta">Created {{ $user->created_at?->diffForHumans() }}</div>
                                </td>
                                <td>
                                    <span class="pill">{{ $user->isAdmin() ? 'Administrator' : ucfirst($user->role) }}</span>
                                    <span class="pill">{{ ucfirst($user->subscription_tier ?? 'standard') }}</span>
                                </td>
                                <td>
                                    @if($user->email_verified_at)
                                        <span class="pill">Verified</span>
                                        <div class="meta">{{ $user->email_verified_at->format('M d, Y h:i A') }}</div>
                                    @else
                                        <span class="pill">Unverified</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="meta">Orders: {{ $user->orders_count }}</div>
                                    <div class="meta">Reviews: {{ $user->reviews_count }}</div>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a class="link-btn" href="{{ route('admin.users.edit', $user) }}">Edit</a>
                                        @if(auth()->id() !== $user->id)
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user account?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="link-btn danger">Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="pagination">{{ $users->links() }}</div>
            @else
                <div class="empty">No users matched the current filters.</div>
            @endif
        </div>
    </div>
</div>
@endsection

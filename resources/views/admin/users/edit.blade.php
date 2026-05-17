@extends('layout.main')

@section('title', 'Edit User')

@push('styles')
<style>
    .wrap{max-width:900px;margin:0 auto}
    .head{display:flex;justify-content:space-between;align-items:flex-start;gap:14px;flex-wrap:wrap;margin-bottom:18px}
    .title{font-size:32px;font-weight:900;color:#f5f5f4}
    .subtitle{margin-top:6px;font-size:14px;color:rgba(255,255,255,.78)}
    .btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;border:none;cursor:pointer}
    .btn-primary{background:linear-gradient(135deg,#3b2217,#5b3a27);color:#fff}
    .btn-ghost{background:rgba(255,255,255,.86);color:#2b1b12;border:1px solid rgba(43,27,18,.15)}
    .card{background:rgba(255,255,255,.95);border:1px solid rgba(43,27,18,.12);border-radius:18px;box-shadow:0 16px 45px rgba(0,0,0,.18);overflow:hidden}
    .card-body{padding:20px}
    .form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px}
    .field{display:flex;flex-direction:column;gap:8px}.full{grid-column:1/-1}
    label{font-weight:900;color:#2b1b12} input,select{height:44px;padding:0 12px;border-radius:12px;border:1px solid rgba(43,27,18,.18)}
    .hint{font-size:12px;color:rgba(43,27,18,.65)} .error{font-size:12px;color:#b91c1c;font-weight:700}
    .check-row{display:flex;align-items:center;gap:10px}.check-row input{height:auto}
    .actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:18px}
    @media (max-width:700px){.form-grid{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="head">
        <div>
            <div class="title">Edit User</div>
            <div class="subtitle">Update account role, tier, verification state, and credentials for {{ $user->name }}.</div>
        </div>
        <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">← Back</a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')
                @include('admin.users._form', ['user' => $user])

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                    <a class="btn btn-ghost" href="{{ route('admin.users.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

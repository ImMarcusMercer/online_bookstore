@extends('layout.main')

@section('title', 'Audit Logs')

@push('styles')
<style>
    .wrap{max-width:1280px;margin:0 auto}.title{font-size:30px;font-weight:900;color:#fff;margin-bottom:6px}.subtitle{color:rgba(255,255,255,.8);margin-bottom:18px}.card{background:rgba(255,255,255,.94);border-radius:18px;border:1px solid rgba(43,27,18,.12)}.head{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);font-weight:900}.body{padding:16px}.filters{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:14px}.filters input,.filters select{width:100%;padding:10px 12px;border-radius:12px;border:1px solid #d6d3d1}.table{width:100%;border-collapse:collapse}.table th,.table td{padding:10px 8px;border-bottom:1px solid #e7e5e4;text-align:left;vertical-align:top;font-size:14px}.btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;border:none;cursor:pointer;background:#3b2217;color:#fff}@media(max-width:1000px){.filters{grid-template-columns:1fr}}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="title">Audit Logs</div>
    <div class="subtitle">Searchable change tracking with value diffs and checksums.</div>

    <div class="card">
        <div class="head">Filter Audit Trail</div>
        <div class="body">
            <form method="GET">
                <div class="filters">
                    <select name="user_id">
                        <option value="">All users</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    <select name="event">
                        <option value="">All events</option>
                        @foreach($events as $event)
                            <option value="{{ $event }}" @selected(request('event') == $event)>{{ $event }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="from" value="{{ request('from') }}">
                    <input type="date" name="to" value="{{ request('to') }}">
                </div>
                <button class="btn" type="submit">Apply Filters</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-top:14px;">
        <div class="head">Audit Entries</div>
        <div class="body" style="overflow:auto;">
            <table class="table">
                <thead><tr><th>ID</th><th>When</th><th>User</th><th>Event</th><th>Target</th><th>Old Values</th><th>New Values</th><th>Checksum</th><th>Integrity</th></tr></thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->id }}</td>
                            <td>{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                            <td>{{ $log->user?->email ?? 'System' }}</td>
                            <td>{{ $log->event }}</td>
                            <td>{{ class_basename((string) $log->auditable_type) }} #{{ $log->auditable_id }}</td>
                            <td><pre style="white-space:pre-wrap;font-size:12px;">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                            <td><pre style="white-space:pre-wrap;font-size:12px;">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                            <td style="font-size:12px;">{{ $log->checksum }}</td>
                            <td>{{ $log->checksumIsValid() ? 'Valid' : 'Tampered' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9">No audit logs available.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:12px;">{{ $logs->links() }}</div>
        </div>
    </div>
</div>
@endsection

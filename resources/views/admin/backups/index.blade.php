@extends('layout.main')

@section('title', 'Backups')

@push('styles')
<style>
    .wrap{max-width:1100px;margin:0 auto}.title{font-size:30px;font-weight:900;color:#fff;margin-bottom:6px}.subtitle{color:rgba(255,255,255,.8);margin-bottom:18px}.card{background:rgba(255,255,255,.94);border-radius:18px;border:1px solid rgba(43,27,18,.12)}.head{padding:14px 16px;border-bottom:1px solid rgba(43,27,18,.1);font-weight:900}.body{padding:16px}.btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;font-weight:900;text-decoration:none;border:none;cursor:pointer;background:#3b2217;color:#fff}.table{width:100%;border-collapse:collapse}.table th,.table td{padding:10px 8px;border-bottom:1px solid #e7e5e4;text-align:left}
</style>
@endpush

@section('content')
<div class="wrap">
    <div class="title">Backup Management</div>
    <div class="subtitle">Manual trigger, monitoring history, and health visibility.</div>

    <div class="card">
        <div class="head">Run Backup</div>
        <div class="body">
            <form method="POST" action="{{ route('admin.backups.run') }}">
                @csrf
                <button class="btn" type="submit">Run Manual Backup</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-top:14px;">
        <div class="head">Backup History</div>
        <div class="body" style="overflow:auto;">
            <table class="table">
                <thead><tr><th>ID</th><th>Status</th><th>Type</th><th>Summary</th><th>Started</th><th>Completed</th><th>Verified</th></tr></thead>
                <tbody>
                    @forelse($backups as $backup)
                        <tr>
                            <td>{{ $backup->id }}</td>
                            <td>{{ $backup->status }}</td>
                            <td>{{ $backup->backup_type }}</td>
                            <td>{{ $backup->summary }}</td>
                            <td>{{ $backup->started_at?->format('Y-m-d H:i') }}</td>
                            <td>{{ $backup->completed_at?->format('Y-m-d H:i') }}</td>
                            <td>{{ $backup->verified_at?->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No backup logs available.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div style="margin-top:12px;">{{ $backups->links() }}</div>
        </div>
    </div>
</div>
@endsection

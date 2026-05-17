@extends('layout.main')

@section('title', 'AI Usage Dashboard')

@section('content')
<style>
    .ai-admin-wrap{max-width:1180px;margin:0 auto;display:grid;gap:18px}
    .ai-admin-card{background:rgba(255,255,255,.94);border-radius:22px;padding:22px;box-shadow:0 20px 55px rgba(0,0,0,.22);border:1px solid rgba(77,49,31,.10)}
    .ai-admin-title{font-size:30px;font-weight:950;color:#2b1b12;margin-bottom:6px}
    .ai-admin-sub{color:rgba(43,27,18,.72);line-height:1.6}
    .ai-kpi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
    .ai-kpi{background:#f7efe7;border-radius:18px;padding:18px;border:1px solid #ead6c7}
    .ai-kpi span{display:block;color:rgba(43,27,18,.62);font-weight:800;font-size:13px;text-transform:uppercase;letter-spacing:.04em}
    .ai-kpi strong{display:block;margin-top:7px;font-size:28px;color:#2b1b12}
    .ai-table{width:100%;border-collapse:collapse;font-size:14px}
    .ai-table th,.ai-table td{padding:12px;border-bottom:1px solid #eadfd5;text-align:left;vertical-align:top}
    .ai-table th{color:#5c4030;font-size:12px;text-transform:uppercase;letter-spacing:.04em;background:#fbf6f0}
    .ai-badge{display:inline-flex;padding:5px 9px;border-radius:999px;background:#efe2d4;color:#3b2619;font-weight:900;font-size:12px}
    @media(max-width:820px){.ai-kpi-grid{grid-template-columns:1fr}.ai-table{display:block;overflow-x:auto;white-space:nowrap}}
</style>

<div class="ai-admin-wrap">
    <section class="ai-admin-card">
        <div class="ai-admin-title">AI Usage Dashboard</div>
        <p class="ai-admin-sub">Tracks Lab 8 provider usage, fallback activity, token estimates, latency, and audit events for the AI Book Assistant.</p>
    </section>

    @unless($hasTables)
        <section class="ai-admin-card">
            <strong>AI tables are not migrated yet.</strong>
            <p class="ai-admin-sub" style="margin-top:8px;">Run <code>php artisan migrate</code> to enable AI conversation history, usage logs, and audit logs.</p>
        </section>
    @endunless

    <section class="ai-kpi-grid">
        <div class="ai-kpi"><span>Conversations</span><strong>{{ number_format($summary['total_conversations']) }}</strong></div>
        <div class="ai-kpi"><span>Messages</span><strong>{{ number_format($summary['total_messages']) }}</strong></div>
        <div class="ai-kpi"><span>Total Tokens</span><strong>{{ number_format($summary['total_tokens']) }}</strong></div>
        <div class="ai-kpi"><span>Estimated Cost</span><strong>₱ {{ number_format($summary['estimated_cost'] * 58, 4) }}</strong></div>
        <div class="ai-kpi"><span>Avg Latency</span><strong>{{ number_format($summary['average_latency_ms']) }} ms</strong></div>
        <div class="ai-kpi"><span>Fallback Uses</span><strong>{{ number_format($summary['fallback_count']) }}</strong></div>
    </section>

    <section class="ai-admin-card">
        <h2 style="margin-bottom:14px;">Provider Breakdown</h2>
        <table class="ai-table">
            <thead><tr><th>Provider</th><th>Calls</th><th>Tokens</th><th>Estimated Cost</th><th>Average Latency</th></tr></thead>
            <tbody>
                @forelse($providerBreakdown as $row)
                    <tr>
                        <td><span class="ai-badge">{{ $row->provider }}</span></td>
                        <td>{{ number_format($row->calls) }}</td>
                        <td>{{ number_format($row->tokens) }}</td>
                        <td>₱ {{ number_format(((float) $row->cost) * 58, 4) }}</td>
                        <td>{{ number_format((float) $row->avg_latency) }} ms</td>
                    </tr>
                @empty
                    <tr><td colspan="5">No AI usage yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="ai-admin-card">
        <h2 style="margin-bottom:14px;">Recent AI Usage</h2>
        <table class="ai-table">
            <thead><tr><th>Date</th><th>User</th><th>Feature</th><th>Provider</th><th>Model</th><th>Tokens</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($recentUsage as $log)
                    <tr>
                        <td>{{ $log->created_at?->format('M d, Y H:i') }}</td>
                        <td>{{ $log->user?->name ?? 'Guest / System' }}</td>
                        <td>{{ $log->feature }}</td>
                        <td>{{ $log->provider }}</td>
                        <td>{{ $log->model }}</td>
                        <td>{{ number_format($log->total_tokens) }}</td>
                        <td>{{ $log->status }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">No usage records yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>

    <section class="ai-admin-card">
        <h2 style="margin-bottom:14px;">Recent AI Audit Events</h2>
        <table class="ai-table">
            <thead><tr><th>Date</th><th>User</th><th>Event</th><th>Provider</th><th>Confidence</th><th>Input Hash</th><th>Output Hash</th></tr></thead>
            <tbody>
                @forelse($recentAudits as $audit)
                    <tr>
                        <td>{{ $audit->created_at?->format('M d, Y H:i') }}</td>
                        <td>{{ $audit->user?->name ?? 'Guest / System' }}</td>
                        <td>{{ $audit->event }}</td>
                        <td>{{ $audit->provider }}</td>
                        <td>{{ $audit->confidence }}</td>
                        <td><code>{{ \Illuminate\Support\Str::limit($audit->input_hash, 14, '') }}</code></td>
                        <td><code>{{ \Illuminate\Support\Str::limit((string) $audit->output_hash, 14, '') }}</code></td>
                    </tr>
                @empty
                    <tr><td colspan="7">No audit events yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</div>
@endsection

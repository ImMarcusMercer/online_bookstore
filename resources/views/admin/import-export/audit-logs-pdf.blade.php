<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Audit Logs Export</title>
    <style>
        body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#222}
        h1{margin:0 0 6px;font-size:20px}
        table{width:100%;border-collapse:collapse}
        th,td{border:1px solid #ccc;padding:6px;text-align:left;vertical-align:top}
        th{background:#f3f4f6}
        pre{white-space:pre-wrap;word-break:break-word;margin:0;font-size:10px}
    </style>
</head>
<body>
    <h1>Audit Logs Export</h1>
    <p>Generated at {{ now()->format('Y-m-d H:i:s') }} | Records: {{ $logs->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>User</th>
                <th>Event</th>
                <th>Target</th>
                <th>Old Values</th>
                <th>New Values</th>
            </tr>
        </thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $log->user?->email ?? 'System' }}</td>
                    <td>{{ $log->event }}</td>
                    <td>{{ class_basename((string) $log->auditable_type) }} #{{ $log->auditable_id }}</td>
                    <td><pre>{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                    <td><pre>{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No audit logs matched the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

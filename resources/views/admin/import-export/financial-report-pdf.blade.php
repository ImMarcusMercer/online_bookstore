<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Financial Report</title>
    <style>
        body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222}
        h1{margin:0 0 6px;font-size:20px}
        .summary{margin-bottom:14px}
        table{width:100%;border-collapse:collapse}
        th,td{border:1px solid #ccc;padding:6px 8px;text-align:left}
        th{background:#f3f4f6}
    </style>
</head>
<body>
    <h1>Financial Report</h1>
    <div class="summary">
        Generated at {{ now()->format('Y-m-d H:i:s') }}<br>
        Grouped by: {{ ucfirst($groupBy) }}<br>
        Tax rate: {{ number_format($taxRate, 2) }}%
    </div>

    <table>
        <thead>
            <tr>
                <th>Period</th>
                <th>Completed Orders</th>
                <th>Gross Revenue</th>
                <th>Estimated Tax</th>
                <th>Net Revenue</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td>{{ $row['period'] }}</td>
                    <td>{{ $row['completed_orders'] }}</td>
                    <td>₱ {{ number_format((float) $row['gross_revenue'], 2) }}</td>
                    <td>₱ {{ number_format((float) $row['estimated_tax'], 2) }}</td>
                    <td>₱ {{ number_format((float) $row['net_revenue'], 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No completed orders matched the selected date range.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th>Total</th>
                <th>{{ $rows->sum('completed_orders') }}</th>
                <th>₱ {{ number_format((float) $totals['gross'], 2) }}</th>
                <th>₱ {{ number_format((float) $totals['tax'], 2) }}</th>
                <th>₱ {{ number_format((float) $totals['net'], 2) }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>

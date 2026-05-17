<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders Export</title>
    <style>
        body{font-family:DejaVu Sans, sans-serif;font-size:12px;color:#222}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ccc;padding:6px;text-align:left}th{background:#f3f4f6}
    </style>
</head>
<body>
    <h1>PageTurner Orders Export</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Status</th>
                <th>Items</th>
                <th>Total</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->customer_name ?: $order->user?->name }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>{{ $order->orderItems->sum('quantity') }}</td>
                    <td>₱ {{ number_format($order->total_amount, 2) }}</td>
                    <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

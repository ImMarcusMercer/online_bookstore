<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Books Export</title>
    <style>
        body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#222}
        h1{margin:0 0 6px;font-size:20px}
        .meta{margin-bottom:12px;color:#555}
        table{width:100%;border-collapse:collapse}
        th,td{border:1px solid #ccc;padding:6px 8px;text-align:left;vertical-align:top}
        th{background:#f3f4f6}
    </style>
</head>
<body>
    <h1>Books Export</h1>
    <div class="meta">
        Generated at {{ now()->format('Y-m-d H:i:s') }}<br>
        Records: {{ $books->count() }}
    </div>

    <table>
        <thead>
            <tr>
                @foreach($columns as $column)
                    <th>{{ $columnLabels[$column] ?? ucfirst(str_replace('_', ' ', $column)) }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr>
                    @foreach($columns as $column)
                        <td>
                            @switch($column)
                                @case('category')
                                    {{ $book->category?->name }}
                                    @break
                                @case('published_at')
                                    {{ $book->published_at?->format('Y-m-d') }}
                                    @break
                                @case('created_at')
                                    {{ $book->created_at?->format('Y-m-d H:i:s') }}
                                    @break
                                @default
                                    {{ data_get($book, $column) }}
                            @endswitch
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ count($columns) }}">No books matched the export filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

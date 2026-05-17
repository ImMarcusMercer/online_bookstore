<?php

namespace App\Exports;

use App\Models\Book;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class BooksExport implements FromQuery, ShouldQueue, WithChunkReading, WithHeadings, WithMapping
{
    use Exportable;

    protected array $columns;

    public function __construct(protected array $filters = [], array $columns = [])
    {
        $this->columns = $columns !== [] ? $columns : [
            'id', 'isbn', 'title', 'author', 'publisher', 'category', 'price', 'format', 'stock_quantity', 'published_at', 'description', 'created_at',
        ];
    }

    public function query()
    {
        return Book::query()
            ->select(['id', 'category_id', 'isbn', 'title', 'author', 'publisher', 'price', 'format', 'stock_quantity', 'description', 'published_at', 'created_at'])
            ->with('category:id,name')
            ->when(! empty($this->filters['selected_book_ids']), fn ($query) => $query->whereIn('id', $this->filters['selected_book_ids']))
            ->when(($this->filters['category_id'] ?? null), fn ($query, $value) => $query->where('category_id', $value))
            ->when(($this->filters['min_price'] ?? null) !== null, fn ($query) => $query->where('price', '>=', $this->filters['min_price']))
            ->when(($this->filters['max_price'] ?? null) !== null, fn ($query) => $query->where('price', '<=', $this->filters['max_price']))
            ->when(($this->filters['stock_status'] ?? null) === 'in_stock', fn ($query) => $query->where('stock_quantity', '>', 0))
            ->when(($this->filters['stock_status'] ?? null) === 'out_of_stock', fn ($query) => $query->where('stock_quantity', '<=', 0))
            ->when(($this->filters['from'] ?? null), fn ($query, $value) => $query->whereDate('created_at', '>=', $value))
            ->when(($this->filters['to'] ?? null), fn ($query, $value) => $query->whereDate('created_at', '<=', $value))
            ->orderBy('id');
    }

    public function chunkSize(): int
    {
        return 2000;
    }

    public function headings(): array
    {
        return $this->columns;
    }

    public function map($book): array
    {
        $row = [
            'id' => $book->id,
            'isbn' => $book->isbn,
            'title' => $book->title,
            'author' => $book->author,
            'publisher' => $book->publisher,
            'category' => $book->category?->name,
            'price' => $book->price,
            'format' => $book->format,
            'stock_quantity' => $book->stock_quantity,
            'published_at' => optional($book->published_at)?->toDateString(),
            'description' => $book->description,
            'created_at' => optional($book->created_at)?->toDateTimeString(),
        ];

        return array_map(fn ($column) => $row[$column] ?? null, $this->columns);
    }
}

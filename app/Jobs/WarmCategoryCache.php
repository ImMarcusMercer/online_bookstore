<?php

namespace App\Jobs;

use App\Models\Book;
use App\Services\BookCacheService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Schema;

class WarmCategoryCache implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 2;

    public function __construct(public int $categoryId)
    {
    }

    public function handle(BookCacheService $cache): void
    {
        $publishedColumn = Schema::hasColumn('books', 'published_at') ? 'published_at' : 'created_at';

        $books = Book::query()
            ->select(array_values(array_filter([
                'id', 'category_id', 'isbn', 'title', 'author', 'price', 'stock_quantity',
                Schema::hasColumn('books', 'published_at') ? 'published_at' : null,
            ])))
            ->where('category_id', $this->categoryId)
            ->when(Schema::hasColumn('books', 'is_active'), fn ($query) => $query->where('is_active', true))
            ->orderByDesc($publishedColumn)
            ->limit(1000)
            ->get();

        $cache->remember(
            "category:{$this->categoryId}:popular",
            fn () => $books,
            7200,
            [BookCacheService::TAG_CATALOG, $cache->categoryTag($this->categoryId)]
        );
    }
}

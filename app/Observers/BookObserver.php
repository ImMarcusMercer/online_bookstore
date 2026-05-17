<?php

namespace App\Observers;

use App\Models\Book;
use App\Services\BookCacheService;

class BookObserver
{
    public function saved(Book $book): void
    {
        $this->cache()->forget($this->cache()->bookIsbnKey((string) $book->isbn));
        $this->cache()->invalidateCatalog((int) $book->category_id);
    }

    public function deleted(Book $book): void
    {
        $this->cache()->forget($this->cache()->bookIsbnKey((string) $book->isbn));
        $this->cache()->invalidateCatalog((int) $book->category_id);
    }

    protected function cache(): BookCacheService
    {
        return app(BookCacheService::class);
    }
}

<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Config;
use Throwable;

class BookCacheService
{
    public const TAG_CATALOG = 'books:catalog';
    public const TAG_SEARCH = 'books:search';
    public const TAG_BESTSELLERS = 'books:bestsellers';

    public function remember(string $key, Closure $callback, int $seconds = 300, array $tags = []): mixed
    {
        $key = $this->normalizeKey($key);

        if ($this->supportsTags() && $tags !== []) {
            try {
                return Cache::tags($tags)->remember($key, $seconds, $callback);
            } catch (Throwable) {
                // Fallback for local file/database cache drivers.
            }
        }

        return Cache::remember($key, $seconds, $callback);
    }

    public function forget(string $key): void
    {
        Cache::forget($this->normalizeKey($key));
    }

    public function invalidateCatalog(?int $categoryId = null): void
    {
        $tags = [self::TAG_CATALOG, self::TAG_SEARCH, self::TAG_BESTSELLERS];

        if ($categoryId !== null) {
            $tags[] = $this->categoryTag($categoryId);
        }

        if ($this->supportsTags()) {
            try {
                Cache::tags($tags)->flush();
                return;
            } catch (Throwable) {
                // Continue to cache-version fallback.
            }
        }

        Cache::increment('books:cache-version');
    }

    public function categoryTag(int $categoryId): string
    {
        return "category:{$categoryId}";
    }

    public function bookIsbnKey(string $isbn): string
    {
        return 'book:isbn:'.strtolower($isbn).':v'.$this->version();
    }

    public function catalogKey(array $filters): string
    {
        ksort($filters);

        return 'books:catalog:'.md5(json_encode($filters)).':v'.$this->version();
    }

    public function searchKey(string $term, array $filters = []): string
    {
        ksort($filters);

        return 'books:search:'.md5($term.'|'.json_encode($filters)).':v'.$this->version();
    }

    public function version(): int
    {
        return (int) Cache::get('books:cache-version', 1);
    }

    protected function supportsTags(): bool
    {
        $store = (string) Config::get('cache.default', 'file');
        $driver = (string) Config::get("cache.stores.{$store}.driver", $store);

        return in_array($driver, ['redis', 'memcached'], true);
    }

    protected function normalizeKey(string $key): string
    {
        return preg_replace('/[^A-Za-z0-9:_\-.]/', '_', $key) ?: md5($key);
    }
}

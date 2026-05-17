<?php

namespace App\Repositories;

use App\Models\Book;
use App\Services\BookCacheService;
use Illuminate\Contracts\Pagination\CursorPaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BookRepository
{
    public function __construct(protected BookCacheService $cache)
    {
    }

    public function activeCatalog(array $filters = [], int $perPage = 100): CursorPaginator
    {
        $perPage = max(1, min(100, $perPage));
        $filters = array_merge([
            'category_id' => null,
            'min_price' => null,
            'max_price' => null,
            'stock_status' => null,
            'cursor' => request('cursor'),
            'sort' => 'published_desc',
        ], $filters);

        $query = $this->baseCatalogQuery()
            ->when($filters['category_id'], fn (Builder $query, $value) => $query->where('category_id', $value))
            ->when($filters['min_price'] !== null, fn (Builder $query) => $query->where('price', '>=', (float) $filters['min_price']))
            ->when($filters['max_price'] !== null, fn (Builder $query) => $query->where('price', '<=', (float) $filters['max_price']))
            ->when($filters['stock_status'] === 'in_stock', fn (Builder $query) => $query->where('stock_quantity', '>', 0))
            ->when($filters['stock_status'] === 'out_of_stock', fn (Builder $query) => $query->where('stock_quantity', '<=', 0));

        match ($filters['sort']) {
            'price_asc' => $query->orderBy('price')->orderBy('id'),
            'price_desc' => $query->orderByDesc('price')->orderByDesc('id'),
            'title_asc' => $query->orderBy('title')->orderBy('id'),
            default => $query->orderByDesc($this->publishedColumn())->orderByDesc('id'),
        };

        $cacheTags = [BookCacheService::TAG_CATALOG];
        if ($filters['category_id']) {
            $cacheTags[] = $this->cache->categoryTag((int) $filters['category_id']);
        }

        return $this->cache->remember(
            $this->cache->catalogKey(array_merge($filters, ['per_page' => $perPage])),
            fn () => $query->cursorPaginate($perPage),
            120,
            $cacheTags
        );
    }

    public function findByIsbn(string $isbn): ?Book
    {
        $isbn = strtoupper(preg_replace('/[^0-9X]/i', '', $isbn) ?? '');

        return $this->cache->remember(
            $this->cache->bookIsbnKey($isbn),
            fn () => Book::query()
                ->select($this->detailColumns())
                ->with(['category:id,name'])
                ->where('isbn', $isbn)
                ->first(),
            900,
            [BookCacheService::TAG_CATALOG]
        );
    }

    public function searchCatalog(string $term, array $filters = [], int $perPage = 100): CursorPaginator
    {
        $term = trim($term);
        $perPage = max(1, min(100, $perPage));

        $query = $this->baseCatalogQuery();

        if ($term !== '') {
            $driver = DB::connection()->getDriverName();

            if (in_array($driver, ['mysql', 'mariadb'], true) && $this->canUseFullText()) {
                $query->whereRaw('MATCH(title, author, description) AGAINST (? IN BOOLEAN MODE)', [$this->toBooleanSearch($term)]);
            } else {
                $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $term).'%';
                $query->where(function (Builder $nested) use ($like) {
                    $nested->where('title', 'like', $like)
                        ->orWhere('author', 'like', $like)
                        ->orWhere('isbn', 'like', $like)
                        ->orWhere('description', 'like', $like);
                });
            }
        }

        $query
            ->when($filters['category_id'] ?? null, fn (Builder $query, $value) => $query->where('category_id', $value))
            ->orderByDesc($this->publishedColumn())
            ->orderByDesc('id');

        return $this->cache->remember(
            $this->cache->searchKey($term, array_merge($filters, ['per_page' => $perPage])),
            fn () => $query->cursorPaginate($perPage),
            120,
            [BookCacheService::TAG_SEARCH]
        );
    }

    public function bestsellerStats(): array
    {
        if (Schema::hasTable('mv_bestseller_stats')) {
            return DB::table('mv_bestseller_stats')->orderByDesc('bestseller_count')->limit(10)->get()->toArray();
        }

        return Book::query()
            ->select('category_id', DB::raw('COUNT(*) as total_books'), DB::raw('AVG(price) as avg_price'), DB::raw('SUM(stock_quantity) as total_inventory'))
            ->when(Schema::hasColumn('books', 'is_active'), fn ($query) => $query->where('is_active', true))
            ->groupBy('category_id')
            ->limit(10)
            ->get()
            ->toArray();
    }

    protected function baseCatalogQuery(): Builder
    {
        $query = Book::query()
            ->select($this->listColumns())
            ->with(['category:id,name']);

        if (Schema::hasColumn('books', 'is_active')) {
            $query->where('is_active', true);
        }

        return $query;
    }

    /** @return array<int, string> */
    protected function listColumns(): array
    {
        $columns = ['id', 'category_id', 'isbn', 'title', 'author', 'price', 'stock_quantity', 'created_at'];

        foreach (['publisher', 'format', 'is_active', 'published_at'] as $column) {
            if (Schema::hasColumn('books', $column)) {
                $columns[] = $column;
            }
        }

        return array_values(array_unique($columns));
    }

    /** @return array<int, string> */
    protected function detailColumns(): array
    {
        $columns = $this->listColumns();
        $columns[] = 'description';
        $columns[] = 'cover_image';

        return array_values(array_unique($columns));
    }

    protected function publishedColumn(): string
    {
        return Schema::hasColumn('books', 'published_at') ? 'published_at' : 'created_at';
    }

    protected function canUseFullText(): bool
    {
        return Schema::hasColumn('books', 'description');
    }

    protected function toBooleanSearch(string $term): string
    {
        return collect(preg_split('/\s+/', $term) ?: [])
            ->filter()
            ->map(fn (string $word) => '+'.preg_replace('/[^A-Za-z0-9]/', '', $word).'*')
            ->implode(' ');
    }
}

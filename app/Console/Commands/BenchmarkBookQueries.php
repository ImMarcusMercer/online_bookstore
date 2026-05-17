<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\QueryPerformanceLog;
use App\Repositories\BookRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BenchmarkBookQueries extends Command
{
    protected $signature = 'benchmark:books {--iterations=100 : Number of repetitions for each benchmark} {--strict : Return non-zero exit code if targets are missed}';

    protected $description = 'Benchmark Lab 7 catalog, ISBN, category, full-text search, and export-oriented book queries.';

    /** @var array<string, float> */
    protected array $targets = [
        'catalog_listing' => 100.0,
        'isbn_lookup' => 50.0,
        'category_filter' => 150.0,
        'full_text_search' => 300.0,
        'export_chunk' => 30000.0,
    ];

    public function handle(BookRepository $books): int
    {
        $iterations = max(1, min(500, (int) $this->option('iterations')));
        $sampleBook = Book::query()->first(['id', 'isbn', 'category_id', 'title']);

        if (! $sampleBook) {
            $this->warn('No books found. Seed sample data first or run php artisan db:seed --class=MassBookSeeder.');
            return self::SUCCESS;
        }

        $searchTerm = collect(explode(' ', (string) $sampleBook->title))->first() ?: 'book';
        $results = [];

        $results['catalog_listing'] = $this->benchmark('Catalog listing', $iterations, function () use ($books) {
            $books->activeCatalog(['cursor' => null], 100)->items();
        });

        $results['isbn_lookup'] = $this->benchmark('ISBN lookup', $iterations, function () use ($books, $sampleBook) {
            $books->findByIsbn((string) $sampleBook->isbn);
        });

        $results['category_filter'] = $this->benchmark('Category filter', $iterations, function () use ($books, $sampleBook) {
            $books->activeCatalog(['category_id' => $sampleBook->category_id, 'cursor' => null], 100)->items();
        });

        $fullTextIterations = max(1, min(50, $iterations));
        $results['full_text_search'] = $this->benchmark('Full-text search', $fullTextIterations, function () use ($books, $searchTerm) {
            $books->searchCatalog((string) $searchTerm, [], 100)->items();
        });

        $results['export_chunk'] = $this->benchmark('Export chunk query', max(1, min(10, $iterations)), function () {
            Book::query()
                ->select(['id', 'isbn', 'title', 'author', 'price', 'stock_quantity'])
                ->orderBy('id')
                ->limit(10000)
                ->get();
        });

        $missed = [];
        $rows = [];

        foreach ($results as $name => $stats) {
            $target = $this->targets[$name];
            $passed = $stats['avg_ms'] <= $target;

            if (! $passed) {
                $missed[] = $name;
            }

            $rows[] = [
                $name,
                number_format($stats['avg_ms'], 2).' ms',
                number_format($stats['min_ms'], 2).' ms',
                number_format($stats['max_ms'], 2).' ms',
                number_format($target, 2).' ms',
                $passed ? 'PASS' : 'REVIEW',
            ];

            $this->recordPerformance($name, $stats, $target, $passed);
        }

        $this->table(['Query', 'Average', 'Min', 'Max', 'Target', 'Result'], $rows);

        if ($missed !== []) {
            $this->warn('Some targets were missed: '.implode(', ', $missed).'. Review indexes, cache driver, and dataset size.');
            return $this->option('strict') ? self::FAILURE : self::SUCCESS;
        }

        $this->info('All Lab 7 benchmark targets passed.');
        return self::SUCCESS;
    }

    /** @return array{avg_ms: float, min_ms: float, max_ms: float, total_ms: float} */
    protected function benchmark(string $label, int $iterations, callable $callback): array
    {
        $callback(); // warmup
        $durations = [];

        for ($i = 0; $i < $iterations; $i++) {
            $start = hrtime(true);
            $callback();
            $durations[] = (hrtime(true) - $start) / 1_000_000;
        }

        return [
            'avg_ms' => array_sum($durations) / count($durations),
            'min_ms' => min($durations),
            'max_ms' => max($durations),
            'total_ms' => array_sum($durations),
        ];
    }

    /** @param array{avg_ms: float, min_ms: float, max_ms: float, total_ms: float} $stats */
    protected function recordPerformance(string $name, array $stats, float $target, bool $passed): void
    {
        if (! Schema::hasTable('query_performance_logs')) {
            return;
        }

        QueryPerformanceLog::create([
            'query_name' => $name,
            'average_ms' => $stats['avg_ms'],
            'minimum_ms' => $stats['min_ms'],
            'maximum_ms' => $stats['max_ms'],
            'total_ms' => $stats['total_ms'],
            'target_ms' => $target,
            'passed' => $passed,
            'connection' => DB::connection()->getName(),
            'meta' => [
                'driver' => DB::connection()->getDriverName(),
                'record_count' => Book::query()->count(),
            ],
        ]);
    }
}

<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RefreshMaterializedViews extends Command
{
    protected $signature = 'app:refresh-materialized-views';

    protected $description = 'Refresh Lab 7 simulated materialized view tables for bestseller and inventory reporting.';

    public function handle(): int
    {
        if (! Schema::hasTable('mv_bestseller_stats')) {
            $this->warn('mv_bestseller_stats table is missing. Run migrations first.');
            return self::FAILURE;
        }

        DB::transaction(function () {
            DB::table('mv_bestseller_stats')->truncate();

            $activeColumn = Schema::hasColumn('books', 'is_active') ? 'is_active' : null;
            $publishedColumn = Schema::hasColumn('books', 'published_at') ? 'published_at' : 'created_at';

            Book::query()
                ->select([
                    'category_id',
                    DB::raw('COUNT(*) as total_books'),
                    DB::raw('AVG(price) as avg_price'),
                    DB::raw('SUM(stock_quantity) as total_inventory'),
                    DB::raw('SUM(CASE WHEN stock_quantity > 500 THEN 1 ELSE 0 END) as bestseller_count'),
                    DB::raw("MAX({$publishedColumn}) as latest_publication"),
                ])
                ->when($activeColumn, fn ($query) => $query->where($activeColumn, true))
                ->groupBy('category_id')
                ->orderBy('category_id')
                ->chunk(500, function ($rows) {
                    $payload = $rows->map(fn ($row) => [
                        'category_id' => $row->category_id,
                        'total_books' => $row->total_books,
                        'avg_price' => $row->avg_price,
                        'total_inventory' => $row->total_inventory,
                        'bestseller_count' => $row->bestseller_count,
                        'latest_publication' => $row->latest_publication,
                        'refreshed_at' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])->all();

                    if ($payload !== []) {
                        DB::table('mv_bestseller_stats')->insert($payload);
                    }
                });
        });

        $this->info('mv_bestseller_stats refreshed successfully.');
        return self::SUCCESS;
    }
}

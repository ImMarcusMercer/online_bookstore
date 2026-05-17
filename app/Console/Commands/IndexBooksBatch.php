<?php

namespace App\Console\Commands;

use App\Models\Book;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;

class IndexBooksBatch extends Command
{
    protected $signature = 'books:index-batch {--chunk=2000 : Number of records per indexing chunk}';

    protected $description = 'Queue or process book search indexing in observable chunks for Lab 7.';

    public function handle(): int
    {
        $chunk = max(100, min(10000, (int) $this->option('chunk')));
        $processed = 0;

        Book::query()
            ->when(Schema::hasColumn('books', 'is_active'), fn ($query) => $query->where('is_active', true))
            ->orderBy('id')
            ->chunkById($chunk, function ($books) use (&$processed) {
                foreach ($books as $book) {
                    if (method_exists($book, 'searchable')) {
                        $book->searchable();
                    }
                }

                $processed += $books->count();
                $this->info("Indexed/queued {$processed} books...");
            });

        $this->info("Book indexing complete. Processed={$processed}");
        return self::SUCCESS;
    }
}

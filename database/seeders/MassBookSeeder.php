<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Services\BookCacheService;
use Database\Factories\BookFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MassBookSeeder extends Seeder
{
    private const DEFAULT_CHUNK_SIZE = 5000;
    private const DEFAULT_TOTAL_RECORDS = 1000000;

    public function run(): void
    {
        $totalRecords = (int) env('LAB7_MASS_BOOK_TOTAL', self::DEFAULT_TOTAL_RECORDS);
        $chunkSize = (int) env('LAB7_MASS_BOOK_CHUNK', self::DEFAULT_CHUNK_SIZE);
        $chunkSize = max(100, min(10000, $chunkSize));

        $existingCount = (int) DB::table('books')->count();
        $remaining = max(0, $totalRecords - $existingCount);

        if ($remaining === 0) {
            $this->command?->info("books already contains {$existingCount} records; no mass seeding required.");
            return;
        }

        BookFactory::resetCategoryCache();
        BookFactory::resetIsbnSequence($existingCount + 100000);

        $inserted = 0;
        $startTime = microtime(true);
        $this->command?->info("Starting Lab 7 mass seeding: target={$totalRecords}, existing={$existingCount}, remaining={$remaining}, chunk={$chunkSize}");

        while ($inserted < $remaining) {
            $batchSize = min($chunkSize, $remaining - $inserted);

            $books = Book::factory()
                ->count($batchSize)
                ->make()
                ->map(fn (Book $book) => $book->getAttributes())
                ->all();

            foreach (array_chunk($books, 1000) as $insertChunk) {
                DB::table('books')->insert($insertChunk);
            }

            $inserted += $batchSize;
            $currentTotal = $existingCount + $inserted;

            if ($inserted % ($chunkSize * 10) === 0 || $inserted === $remaining) {
                unset($books, $insertChunk);
                gc_collect_cycles();

                $memoryMb = round(memory_get_usage(true) / 1024 / 1024, 2);
                $elapsed = round(microtime(true) - $startTime, 2);
                $this->command?->info("Inserted {$inserted}/{$remaining}. Current total={$currentTotal}. Memory={$memoryMb} MB. Elapsed={$elapsed}s");
            }
        }

        $elapsed = round(microtime(true) - $startTime, 2);
        $peakMb = round(memory_get_peak_usage(true) / 1024 / 1024, 2);

        app(BookCacheService::class)->invalidateCatalog();

        $this->command?->info("Lab 7 mass seeding complete. Added={$inserted}. Total=".DB::table('books')->count().". Time={$elapsed}s. Peak memory={$peakMb} MB.");
    }
}

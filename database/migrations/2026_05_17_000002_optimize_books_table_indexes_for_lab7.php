<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->index(['category_id', 'published_at', 'is_active'], 'idx_books_catalog_filter');
            $table->index(['price', 'stock_quantity', 'id'], 'idx_books_price_stock');
            $table->index(['is_active', 'id'], 'idx_books_active_cursor');
            $table->index(['published_at', 'id'], 'idx_books_published_cursor');
            $table->index('isbn', 'idx_books_isbn_lookup');
        });

        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE books ADD FULLTEXT idx_books_fulltext (title, author, description)');
        } elseif ($driver === 'pgsql') {
            // PostgreSQL projects can replace this with a generated tsvector column and GIN index.
            DB::statement("CREATE INDEX IF NOT EXISTS idx_books_fulltext ON books USING GIN (to_tsvector('english', coalesce(title, '') || ' ' || coalesce(author, '') || ' ' || coalesce(description, '')))");
        }
    }

    public function down(): void
    {
        $driver = DB::connection()->getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE books DROP INDEX idx_books_fulltext');
        } elseif ($driver === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS idx_books_fulltext');
        }

        Schema::table('books', function (Blueprint $table) {
            foreach ([
                'idx_books_catalog_filter',
                'idx_books_price_stock',
                'idx_books_active_cursor',
                'idx_books_published_cursor',
                'idx_books_isbn_lookup',
            ] as $index) {
                $table->dropIndex($index);
            }
        });
    }
};

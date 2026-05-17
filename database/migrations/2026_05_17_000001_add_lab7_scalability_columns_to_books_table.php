<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (! Schema::hasColumn('books', 'publisher')) {
                $table->string('publisher')->nullable()->after('author');
            }

            if (! Schema::hasColumn('books', 'format')) {
                $table->string('format', 30)->default('paperback')->after('price');
            }

            if (! Schema::hasColumn('books', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('stock_quantity');
            }

            if (! Schema::hasColumn('books', 'published_at')) {
                $table->timestamp('published_at')->nullable()->after('description');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            foreach (['published_at', 'is_active', 'format', 'publisher'] as $column) {
                if (Schema::hasColumn('books', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mv_bestseller_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('total_books')->default(0);
            $table->decimal('avg_price', 10, 2)->default(0);
            $table->unsignedBigInteger('total_inventory')->default(0);
            $table->unsignedBigInteger('bestseller_count')->default(0);
            $table->timestamp('latest_publication')->nullable();
            $table->timestamp('refreshed_at')->nullable();
            $table->timestamps();
            $table->unique('category_id', 'mv_bestseller_stats_category_unique');
            $table->index(['bestseller_count', 'total_inventory'], 'idx_mv_bestseller_stats_rank');
        });

        Schema::create('query_performance_logs', function (Blueprint $table) {
            $table->id();
            $table->string('query_name');
            $table->decimal('average_ms', 12, 4);
            $table->decimal('minimum_ms', 12, 4)->nullable();
            $table->decimal('maximum_ms', 12, 4)->nullable();
            $table->decimal('total_ms', 14, 4)->nullable();
            $table->decimal('target_ms', 12, 4)->nullable();
            $table->boolean('passed')->default(false);
            $table->string('connection')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['query_name', 'created_at'], 'idx_query_performance_name_date');
            $table->index(['passed', 'created_at'], 'idx_query_performance_passed_date');
        });

        Schema::create('search_index_queue', function (Blueprint $table) {
            $table->id();
            $table->morphs('searchable');
            $table->string('status')->default('pending');
            $table->unsignedInteger('attempts')->default(0);
            $table->text('last_error')->nullable();
            $table->timestamp('available_at')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'available_at'], 'idx_search_index_queue_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_index_queue');
        Schema::dropIfExists('query_performance_logs');
        Schema::dropIfExists('mv_bestseller_stats');
    }
};

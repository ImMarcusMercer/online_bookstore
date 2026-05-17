<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 50);
            $table->string('filename');
            $table->string('disk', 50)->default('local');
            $table->string('path');
            $table->string('status', 30)->default('queued');
            $table->string('duplicate_strategy', 20)->default('skip');
            $table->unsignedInteger('rows_processed')->default(0);
            $table->unsignedInteger('rows_succeeded')->default(0);
            $table->unsignedInteger('rows_failed')->default(0);
            $table->json('failure_report')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_logs');
    }
};

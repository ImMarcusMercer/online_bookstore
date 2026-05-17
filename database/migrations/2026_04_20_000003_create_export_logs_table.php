<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('export_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 50);
            $table->string('format', 20);
            $table->string('filename');
            $table->string('status', 30)->default('processing');
            $table->json('filters')->nullable();
            $table->json('columns')->nullable();
            $table->string('download_disk', 50)->nullable();
            $table->string('download_path')->nullable();
            $table->unsignedInteger('total_records')->nullable();
            $table->json('meta')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('export_logs');
    }
};

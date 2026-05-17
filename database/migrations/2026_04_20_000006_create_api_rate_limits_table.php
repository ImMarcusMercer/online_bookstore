<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_rate_limits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('tier', 30);
            $table->string('ip_address', 45)->nullable();
            $table->string('route')->nullable();
            $table->string('method', 10)->nullable();
            $table->string('limit_key')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['tier', 'created_at']);
            $table->index(['route', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_rate_limits');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id')->nullable()->index();
            $table->string('title')->default('Book assistant chat');
            $table->string('feature')->default('book_assistant')->index();
            $table->string('provider_last_used')->nullable();
            $table->string('status')->default('active')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'feature', 'updated_at'], 'idx_ai_conversations_user_feature');
            $table->index(['session_id', 'feature', 'updated_at'], 'idx_ai_conversations_session_feature');
        });

        Schema::create('ai_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ai_conversation_id')->constrained('ai_conversations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('role', 32);
            $table->longText('content');
            $table->string('provider')->nullable();
            $table->unsignedInteger('tokens')->default(0);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['ai_conversation_id', 'created_at'], 'idx_ai_messages_conversation_date');
            $table->index(['role', 'created_at'], 'idx_ai_messages_role_date');
        });

        Schema::create('ai_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ai_conversation_id')->nullable()->constrained('ai_conversations')->nullOnDelete();
            $table->string('provider', 50);
            $table->string('model')->nullable();
            $table->string('feature')->index();
            $table->unsignedInteger('prompt_tokens')->default(0);
            $table->unsignedInteger('completion_tokens')->default(0);
            $table->unsignedInteger('total_tokens')->default(0);
            $table->decimal('estimated_cost', 12, 8)->default(0);
            $table->unsignedInteger('latency_ms')->default(0);
            $table->string('status')->default('success')->index();
            $table->text('error_message')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['provider', 'created_at'], 'idx_ai_usage_provider_date');
            $table->index(['feature', 'created_at'], 'idx_ai_usage_feature_date');
            $table->index(['user_id', 'created_at'], 'idx_ai_usage_user_date');
        });

        Schema::create('ai_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('ai_conversation_id')->nullable()->constrained('ai_conversations')->nullOnDelete();
            $table->string('feature')->index();
            $table->string('event')->index();
            $table->string('provider')->nullable()->index();
            $table->string('input_hash', 64);
            $table->string('output_hash', 64)->nullable();
            $table->decimal('confidence', 5, 4)->nullable();
            $table->string('status')->default('success')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['feature', 'event', 'created_at'], 'idx_ai_audit_feature_event_date');
            $table->index(['user_id', 'created_at'], 'idx_ai_audit_user_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_audit_logs');
        Schema::dropIfExists('ai_usage_logs');
        Schema::dropIfExists('ai_messages');
        Schema::dropIfExists('ai_conversations');
    }
};

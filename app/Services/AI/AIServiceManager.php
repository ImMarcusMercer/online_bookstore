<?php

namespace App\Services\AI;

use App\Models\AIAuditLog;
use App\Models\AIUsageLog;
use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTOs\AIResponse;
use App\Services\AI\Providers\GeminiProvider;
use App\Services\AI\Providers\OllamaProvider;
use App\Services\AI\Providers\OpenAIProvider;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class AIServiceManager
{
    /** @var array<string, AIProviderInterface> */
    protected array $providers;

    public function __construct()
    {
        $this->providers = [
            'openai' => new OpenAIProvider(),
            'gemini' => new GeminiProvider(),
            'ollama' => new OllamaProvider(),
        ];
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function generate(string $prompt, string $feature = 'book_assistant', array $options = []): AIResponse
    {
        $provider = (string) (config("ai.features.{$feature}") ?: config('ai.default_provider', 'openai'));

        return $this->callProvider($provider, $prompt, $feature, $options);
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function generateWithFallback(string $prompt, string $feature = 'book_assistant', array $options = []): AIResponse
    {
        if (! config('ai.fallback_enabled', true)) {
            return $this->generate($prompt, $feature, $options);
        }

        $featureProvider = (string) (config("ai.features.{$feature}") ?: config('ai.default_provider', 'openai'));
        $chain = collect([$featureProvider])
            ->merge(config('ai.fallback_chain', ['openai', 'gemini', 'ollama']))
            ->filter()
            ->unique()
            ->values();

        $lastError = null;
        $attempt = 0;

        foreach ($chain as $provider) {
            $attempt++;
            try {
                $response = $this->callProvider((string) $provider, $prompt, $feature, $options);

                if ($attempt > 1) {
                    return new AIResponse(
                        provider: $response->provider,
                        model: $response->model,
                        content: $response->content,
                        promptTokens: $response->promptTokens,
                        completionTokens: $response->completionTokens,
                        latencyMs: $response->latencyMs,
                        raw: $response->raw,
                        fallbackUsed: true,
                    );
                }

                return $response;
            } catch (Throwable $exception) {
                $lastError = $exception;
                Log::warning('AI provider failed; trying next fallback provider.', [
                    'feature' => $feature,
                    'provider' => $provider,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        throw new RuntimeException('All AI providers unavailable.'.($lastError ? ' Last error: '.$lastError->getMessage() : ''));
    }

    /**
     * @param  array<string, mixed>  $options
     */
    protected function callProvider(string $providerName, string $prompt, string $feature, array $options): AIResponse
    {
        $provider = $this->providers[$providerName] ?? null;

        if (! $provider) {
            throw new RuntimeException("Unknown AI provider [{$providerName}].");
        }

        if (! $provider->isConfigured()) {
            throw new RuntimeException("AI provider [{$providerName}] is not configured.");
        }

        $response = $provider->generate($prompt, $options);
        $this->logUsage($response, $feature, $options);
        $this->auditDecision($prompt, $response, $feature, $options);

        return $response;
    }

    /**
     * @param  array<string, mixed>  $options
     */
    protected function logUsage(AIResponse $response, string $feature, array $options): void
    {
        if (! Schema::hasTable('ai_usage_logs')) {
            return;
        }

        AIUsageLog::create([
            'user_id' => $options['user_id'] ?? null,
            'ai_conversation_id' => $options['conversation_id'] ?? null,
            'provider' => $response->provider,
            'model' => $response->model,
            'feature' => $feature,
            'prompt_tokens' => $response->promptTokens,
            'completion_tokens' => $response->completionTokens,
            'total_tokens' => $response->totalTokens(),
            'estimated_cost' => $this->estimateCost($response),
            'latency_ms' => $response->latencyMs,
            'status' => 'success',
            'metadata' => [
                'fallback_used' => $response->fallbackUsed,
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>  $options
     */
    protected function auditDecision(string $prompt, AIResponse $response, string $feature, array $options): void
    {
        if (! Schema::hasTable('ai_audit_logs')) {
            return;
        }

        AIAuditLog::create([
            'user_id' => $options['user_id'] ?? null,
            'ai_conversation_id' => $options['conversation_id'] ?? null,
            'feature' => $feature,
            'event' => 'assistant_response_generated',
            'provider' => $response->provider,
            'input_hash' => hash('sha256', $prompt),
            'output_hash' => hash('sha256', $response->content),
            'confidence' => $response->fallbackUsed ? 0.74 : 0.82,
            'status' => 'success',
            'metadata' => [
                'model' => $response->model,
                'latency_ms' => $response->latencyMs,
                'fallback_used' => $response->fallbackUsed,
                'prompt_preview' => mb_substr($prompt, 0, 240),
                'output_preview' => mb_substr($response->content, 0, 240),
            ],
        ]);
    }

    protected function estimateCost(AIResponse $response): float
    {
        $rate = (float) config("ai.cost_per_1k_tokens.{$response->provider}", 0.0);

        return round(($response->totalTokens() / 1000) * $rate, 8);
    }
}

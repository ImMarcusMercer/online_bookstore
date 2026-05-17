<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTOs\AIResponse;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OpenAIProvider implements AIProviderInterface
{
    public function name(): string
    {
        return 'openai';
    }

    public function isConfigured(): bool
    {
        return filled(config('ai.providers.openai.api_key'));
    }

    public function generate(string $prompt, array $options = []): AIResponse
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('OpenAI provider is not configured.');
        }

        $model = (string) config('ai.providers.openai.model', 'gpt-4o-mini');
        $started = microtime(true);

        $response = Http::withToken((string) config('ai.providers.openai.api_key'))
            ->acceptJson()
            ->timeout((int) config('ai.timeout', 20))
            ->connectTimeout((int) config('ai.connect_timeout', 5))
            ->post(rtrim((string) config('ai.providers.openai.base_url'), '/').'/chat/completions', [
                'model' => $model,
                'temperature' => $options['temperature'] ?? config('ai.temperature', 0.3),
                'max_tokens' => $options['max_tokens'] ?? config('ai.max_tokens', 700),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are PageTurner Book Assistant. Answer concisely using the supplied bookstore context. Do not invent stock, prices, orders, or policies. Recommend only books present in the context unless clearly labeled as a general suggestion.',
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('OpenAI request failed: '.$response->status().' '.$response->body());
        }

        $payload = $response->json() ?? [];
        $content = trim((string) data_get($payload, 'choices.0.message.content', ''));

        if ($content === '') {
            throw new RuntimeException('OpenAI returned an empty response.');
        }

        return new AIResponse(
            provider: $this->name(),
            model: $model,
            content: $content,
            promptTokens: (int) data_get($payload, 'usage.prompt_tokens', $this->estimateTokens($prompt)),
            completionTokens: (int) data_get($payload, 'usage.completion_tokens', $this->estimateTokens($content)),
            latencyMs: (int) round((microtime(true) - $started) * 1000),
            raw: $payload,
        );
    }

    protected function estimateTokens(string $text): int
    {
        return max(1, (int) ceil(strlen($text) / 4));
    }
}

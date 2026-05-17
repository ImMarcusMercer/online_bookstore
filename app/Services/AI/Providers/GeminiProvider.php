<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTOs\AIResponse;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiProvider implements AIProviderInterface
{
    public function name(): string
    {
        return 'gemini';
    }

    public function isConfigured(): bool
    {
        return filled(config('ai.providers.gemini.api_key'));
    }

    public function generate(string $prompt, array $options = []): AIResponse
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Gemini provider is not configured.');
        }

        $model = (string) config('ai.providers.gemini.model', 'gemini-1.5-flash');
        $started = microtime(true);
        $url = rtrim((string) config('ai.providers.gemini.base_url'), '/')
            .'/models/'.rawurlencode($model).':generateContent?key='.(string) config('ai.providers.gemini.api_key');

        $response = Http::acceptJson()
            ->timeout((int) config('ai.timeout', 20))
            ->connectTimeout((int) config('ai.connect_timeout', 5))
            ->post($url, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [[
                            'text' => "You are PageTurner Book Assistant. Use only supplied bookstore context for inventory/order facts.\n\n".$prompt,
                        ]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => $options['temperature'] ?? config('ai.temperature', 0.3),
                    'maxOutputTokens' => $options['max_tokens'] ?? config('ai.max_tokens', 700),
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini request failed: '.$response->status().' '.$response->body());
        }

        $payload = $response->json() ?? [];
        $content = trim((string) data_get($payload, 'candidates.0.content.parts.0.text', ''));

        if ($content === '') {
            throw new RuntimeException('Gemini returned an empty response.');
        }

        return new AIResponse(
            provider: $this->name(),
            model: $model,
            content: $content,
            promptTokens: (int) data_get($payload, 'usageMetadata.promptTokenCount', $this->estimateTokens($prompt)),
            completionTokens: (int) data_get($payload, 'usageMetadata.candidatesTokenCount', $this->estimateTokens($content)),
            latencyMs: (int) round((microtime(true) - $started) * 1000),
            raw: $payload,
        );
    }

    protected function estimateTokens(string $text): int
    {
        return max(1, (int) ceil(strlen($text) / 4));
    }
}

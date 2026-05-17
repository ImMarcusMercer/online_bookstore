<?php

namespace App\Services\AI\Providers;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Services\AI\DTOs\AIResponse;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class OllamaProvider implements AIProviderInterface
{
    public function name(): string
    {
        return 'ollama';
    }

    public function isConfigured(): bool
    {
        return (bool) config('ai.providers.ollama.enabled', true);
    }

    public function generate(string $prompt, array $options = []): AIResponse
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Ollama provider is disabled.');
        }

        $model = (string) config('ai.providers.ollama.model', 'llama3.2');
        $started = microtime(true);

        $response = Http::acceptJson()
            ->timeout((int) config('ai.timeout', 20))
            ->connectTimeout((int) config('ai.connect_timeout', 5))
            ->post(rtrim((string) config('ai.providers.ollama.base_url'), '/').'/api/generate', [
                'model' => $model,
                'prompt' => "You are PageTurner Book Assistant. Answer concisely using only the supplied bookstore context for inventory/order facts.\n\n".$prompt,
                'stream' => false,
                'options' => [
                    'temperature' => $options['temperature'] ?? config('ai.temperature', 0.3),
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Ollama request failed: '.$response->status().' '.$response->body());
        }

        $payload = $response->json() ?? [];
        $content = trim((string) data_get($payload, 'response', ''));

        if ($content === '') {
            throw new RuntimeException('Ollama returned an empty response.');
        }

        return new AIResponse(
            provider: $this->name(),
            model: $model,
            content: $content,
            promptTokens: (int) data_get($payload, 'prompt_eval_count', $this->estimateTokens($prompt)),
            completionTokens: (int) data_get($payload, 'eval_count', $this->estimateTokens($content)),
            latencyMs: (int) round((microtime(true) - $started) * 1000),
            raw: $payload,
        );
    }

    protected function estimateTokens(string $text): int
    {
        return max(1, (int) ceil(strlen($text) / 4));
    }
}

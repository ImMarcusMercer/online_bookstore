<?php

namespace App\Services\AI\Contracts;

use App\Services\AI\DTOs\AIResponse;

interface AIProviderInterface
{
    public function name(): string;

    public function isConfigured(): bool;

    /**
     * @param  array<string, mixed>  $options
     */
    public function generate(string $prompt, array $options = []): AIResponse;
}

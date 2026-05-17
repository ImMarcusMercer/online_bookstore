<?php

return [
    /*
    |--------------------------------------------------------------------------
    | PageTurner AI Configuration
    |--------------------------------------------------------------------------
    |
    | Lab 8 uses a provider abstraction so the bookstore assistant can continue
    | working when a cloud provider is missing, rate-limited, or unavailable.
    | Keep real API keys in .env only. Ollama is the required local fallback.
    |
    */

    'default_provider' => env('AI_DEFAULT_PROVIDER', 'openai'),
    'fallback_enabled' => filter_var(env('AI_FALLBACK_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    'fallback_chain' => array_values(array_filter(array_map('trim', explode(',', env('AI_FALLBACK_CHAIN', 'openai,gemini,ollama'))))),
    'timeout' => (int) env('AI_TIMEOUT', 20),
    'connect_timeout' => (int) env('AI_CONNECT_TIMEOUT', 5),
    'temperature' => (float) env('AI_TEMPERATURE', 0.3),
    'max_tokens' => (int) env('AI_MAX_TOKENS', 700),

    'features' => [
        'book_assistant' => env('AI_BOOK_ASSISTANT_PROVIDER', env('AI_DEFAULT_PROVIDER', 'openai')),
    ],

    'providers' => [
        'openai' => [
            'enabled' => (bool) env('OPENAI_API_KEY'),
            'api_key' => env('OPENAI_API_KEY'),
            'base_url' => env('OPENAI_BASE_URL', 'https://api.openai.com/v1'),
            'model' => env('OPENAI_MODEL', 'gpt-4o-mini'),
        ],
        'gemini' => [
            'enabled' => (bool) env('GEMINI_API_KEY'),
            'api_key' => env('GEMINI_API_KEY'),
            'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com/v1beta'),
            'model' => env('GEMINI_MODEL', 'gemini-1.5-flash'),
        ],
        'ollama' => [
            'enabled' => filter_var(env('OLLAMA_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
            'base_url' => rtrim(env('OLLAMA_BASE_URL', 'http://localhost:11434'), '/'),
            'model' => env('OLLAMA_MODEL', 'llama3.2'),
        ],
    ],

    'usage_limits' => [
        'book_assistant_per_minute' => (int) env('AI_BOOK_ASSISTANT_RATE_LIMIT', 20),
        'daily_warning_tokens' => (int) env('AI_DAILY_WARNING_TOKENS', 150000),
    ],

    'cost_per_1k_tokens' => [
        'openai' => (float) env('AI_OPENAI_COST_PER_1K_TOKENS', 0.00015),
        'gemini' => (float) env('AI_GEMINI_COST_PER_1K_TOKENS', 0.000075),
        'ollama' => 0.0,
    ],

    'book_assistant' => [
        'context_book_limit' => (int) env('AI_BOOK_CONTEXT_LIMIT', 8),
        'recent_order_limit' => (int) env('AI_ORDER_CONTEXT_LIMIT', 3),
        'history_limit' => (int) env('AI_CHAT_HISTORY_LIMIT', 8),
        'max_message_length' => (int) env('AI_CHAT_MAX_MESSAGE_LENGTH', 1200),
    ],
];

<?php

return [
    'driver' => env('SCOUT_DRIVER', 'database'),

    'prefix' => env('SCOUT_PREFIX', ''),

    'queue' => env('SCOUT_QUEUE', true),

    'after_commit' => false,

    'chunk' => [
        'searchable' => 2000,
        'unsearchable' => 2000,
    ],

    'soft_delete' => false,

    'identify' => env('SCOUT_IDENTIFY', false),

    'database' => [
        'model_directories' => [app_path('Models')],
        'min_search_length' => 3,
        'prefix_columns' => true,
    ],

    'meilisearch' => [
        'host' => env('MEILISEARCH_HOST', 'http://127.0.0.1:7700'),
        'key' => env('MEILISEARCH_KEY'),
        'index-settings' => [
            App\Models\Book::class => [
                'filterableAttributes' => ['category_id', 'format', 'is_active'],
                'sortableAttributes' => ['price', 'published_at', 'stock_quantity'],
            ],
        ],
    ],
];

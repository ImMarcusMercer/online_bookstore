<?php

namespace Tests\Performance;

use App\Models\Book;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookCatalogLoadTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_endpoint_returns_cursor_paginated_books(): void
    {
        $category = Category::create(['name' => 'Performance', 'description' => 'Performance test category']);

        Book::factory()->count(150)->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $started = microtime(true);
        $response = $this->getJson('/api/books?per_page=100');
        $durationMs = (microtime(true) - $started) * 1000;

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'isbn', 'title', 'author', 'price', 'stockQuantity'],
                ],
                'links',
                'meta',
            ]);

        $this->assertLessThan(1000, $durationMs, 'Local CI catalog response should remain practical. Run benchmark:books for strict Lab 7 targets.');
    }

    public function test_isbn_lookup_endpoint_returns_single_book(): void
    {
        $category = Category::create(['name' => 'Lookup', 'description' => 'Lookup test category']);
        $book = Book::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $this->getJson('/api/books/isbn/'.$book->isbn)
            ->assertOk()
            ->assertJsonPath('data.isbn', $book->isbn);
    }

    public function test_authenticated_order_endpoint_still_works_with_lab7_changes(): void
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->getJson('/api/orders/my')
            ->assertOk();
    }
}

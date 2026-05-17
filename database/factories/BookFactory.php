<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    /** @var array<int> */
    protected static array $categoryIds = [];

    /** @var array<string> */
    protected static array $publishers = [
        'Penguin Random House',
        'HarperCollins',
        'Simon & Schuster',
        'Hachette Book Group',
        'Macmillan Publishers',
        'Scholastic',
        'Oxford University Press',
        'Cambridge University Press',
        'Pearson Education',
        'Wiley',
        'O\'Reilly Media',
        'No Starch Press',
        'Manning Publications',
        'Packt Publishing',
        'PageTurner Press',
    ];

    /** @var array<string> */
    protected static array $formats = ['paperback', 'hardcover', 'ebook', 'audiobook'];

    protected static int $isbnSequence = 100000;

    public static function resetCategoryCache(): void
    {
        self::$categoryIds = [];
    }

    public static function resetIsbnSequence(int $startAt = 100000): void
    {
        self::$isbnSequence = max(1, $startAt);
    }

    public function definition(): array
    {
        $format = $this->faker->randomElement(self::$formats);
        $basePrice = match ($format) {
            'ebook' => $this->faker->randomFloat(2, 4.99, 24.99),
            'audiobook' => $this->faker->randomFloat(2, 9.99, 39.99),
            'hardcover' => $this->faker->randomFloat(2, 18.99, 89.99),
            default => $this->faker->randomFloat(2, 7.99, 49.99),
        };

        $publishedAt = Carbon::create(
            $this->faker->numberBetween(1980, (int) now()->format('Y') + 1),
            $this->faker->numberBetween(1, 12),
            $this->faker->numberBetween(1, 28),
            0,
            0,
            0
        );

        $titlePrefix = $this->faker->randomElement([
            'Guide to', 'Introduction to', 'Advanced', 'Practical', 'Modern', 'Essential',
            'Handbook of', 'Foundations of', 'Stories from', 'Principles of', 'Mastering',
        ]);

        return [
            'isbn' => $this->generateValidIsbn13(),
            'title' => $titlePrefix.' '.$this->faker->words($this->faker->numberBetween(2, 5), true),
            'author' => $this->faker->name(),
            'publisher' => $this->faker->randomElement(self::$publishers),
            'price' => $basePrice,
            'stock_quantity' => $this->faker->numberBetween(0, 1000),
            'category_id' => $this->faker->randomElement($this->categoryIds()),
            'format' => $format,
            'is_active' => $this->faker->boolean(85),
            'description' => $this->faker->paragraph($this->faker->numberBetween(2, 4)),
            'published_at' => $publishedAt,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    public function bestseller(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock_quantity' => $this->faker->numberBetween(600, 2500),
            'is_active' => true,
            'price' => $this->faker->randomFloat(2, 9.99, 34.99),
        ]);
    }

    /**
     * @return array<int>
     */
    protected function categoryIds(): array
    {
        if (self::$categoryIds === []) {
            self::$categoryIds = Category::query()->pluck('id')->map(fn ($id) => (int) $id)->all();

            if (self::$categoryIds === []) {
                self::$categoryIds[] = (int) DB::table('categories')->insertGetId([
                    'name' => 'General Books',
                    'description' => 'Default category used by performance seeders.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return self::$categoryIds;
    }

    protected function generateValidIsbn13(): string
    {
        $body = str_pad((string) (self::$isbnSequence++ % 1000000000), 9, '0', STR_PAD_LEFT);
        $digits = '978'.$body;
        $sum = 0;

        for ($i = 0; $i < 12; $i++) {
            $sum += ((int) $digits[$i]) * ($i % 2 === 0 ? 1 : 3);
        }

        $checkDigit = (10 - ($sum % 10)) % 10;

        return $digits.$checkDigit;
    }
}

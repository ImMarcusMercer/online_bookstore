<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Book extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'category_id',
        'title',
        'author',
        'publisher',
        'isbn',
        'price',
        'format',
        'stock_quantity',
        'is_active',
        'description',
        'cover_image',
        'published_at',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'is_active' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function searchableAs(): string
    {
        return 'books_index';
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'publisher' => $this->publisher,
            'description' => $this->description,
            'category' => $this->category?->name,
            'category_id' => $this->category_id,
            'format' => $this->format,
            'price' => (float) $this->price,
            'stock_quantity' => (int) $this->stock_quantity,
            'published_at' => optional($this->published_at)->toDateString(),
        ];
    }

    public function shouldBeSearchable(): bool
    {
        return (bool) ($this->is_active ?? true);
    }

    public function getAverageRatingAttribute()
    {
        if (array_key_exists('ratings_avg', $this->attributes)) {
            return round($this->attributes['ratings_avg'], 1);
        }

        return round($this->reviews()->avg('rating') ?? 0, 1);
    }
}

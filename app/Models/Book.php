<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title',
        'author',
        'isbn',
        'price',
        'stock_quantity',
        'description',
        'cover_image',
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

    // Average rating accessor
    // Inside Book.php
    public function getAverageRatingAttribute()
    {
        // If we used withAvg(), the value is already in 'ratings_avg'
        if (array_key_exists('ratings_avg', $this->attributes)) {
            return round($this->attributes['ratings_avg'], 1);
        }

        // Fallback for single book instances (only runs if not eager loaded)
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }
}


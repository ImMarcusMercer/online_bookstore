<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaterializedBestsellerStat extends Model
{
    protected $table = 'mv_bestseller_stats';

    protected $fillable = [
        'category_id',
        'total_books',
        'avg_price',
        'total_inventory',
        'bestseller_count',
        'latest_publication',
        'refreshed_at',
    ];

    protected $casts = [
        'avg_price' => 'float',
        'latest_publication' => 'datetime',
        'refreshed_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

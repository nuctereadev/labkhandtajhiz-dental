<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id', 'brand_id', 'name', 'image', 'price', 'old_price', 'discount',
        'sold_percent', 'avail_label', 'chips', 'period', 'is_new', 'is_amazing', 'is_deal',
        'rating', 'votes', 'stock', 'description', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_new' => 'boolean',
        'is_amazing' => 'boolean',
        'is_deal' => 'boolean',
        'is_active' => 'boolean',
    ];

    public const PERIODS = [
        'today' => 'امروز',
        'week' => 'این هفته',
        'month' => 'این ماه',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** @return array<int, string> */
    public function getChipsArrayAttribute(): array
    {
        $parts = preg_split('/[,،|]/u', (string) $this->chips);

        return array_values(array_filter(array_map('trim', $parts ?: [])));
    }

    public function getIsLowStockAttribute(): bool
    {
        return str_starts_with((string) $this->avail_label, 'تنها');
    }
}

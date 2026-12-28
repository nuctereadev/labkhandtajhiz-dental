<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Specialty extends Model
{
    protected $fillable = ['title', 'items_label', 'featured_product_id', 'mini1_id', 'mini2_id', 'mini3_id', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function featured()
    {
        return $this->belongsTo(Product::class, 'featured_product_id');
    }

    public function mini1()
    {
        return $this->belongsTo(Product::class, 'mini1_id');
    }

    public function mini2()
    {
        return $this->belongsTo(Product::class, 'mini2_id');
    }

    public function mini3()
    {
        return $this->belongsTo(Product::class, 'mini3_id');
    }

    /** @return \Illuminate\Support\Collection<int, Product> */
    public function minis()
    {
        return collect([$this->mini1, $this->mini2, $this->mini3])->filter();
    }
}

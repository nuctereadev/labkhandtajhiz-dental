<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['title', 'excerpt', 'body', 'category', 'image', 'author', 'date_label', 'read_label', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public const CATEGORIES = [
        'آموزش' => 'آموزش',
        'بررسی محصول' => 'بررسی محصول',
        'مطب‌داری' => 'مطب‌داری',
        'آموزش بیمار' => 'آموزش بیمار',
        'زیبایی' => 'زیبایی',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}

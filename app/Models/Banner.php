<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['location', 'theme', 'tag', 'title', 'text', 'price_label', 'chips', 'button_label', 'button_style', 'link', 'image', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public const LOCATIONS = [
        'top' => 'بنرهای بالای صفحه',
        'implant' => 'بنر ایمپلنت (ستون پرفروش‌ها)',
    ];

    public const THEMES = [
        'green' => 'سبز',
        'orange' => 'نارنجی',
    ];

    public const BUTTON_STYLES = [
        'dark' => 'تیره',
        'brown' => 'قهوه‌ای',
        'white' => 'سفید',
    ];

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
}

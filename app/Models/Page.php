<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'data',
        'content',
        'template',
        'is_active',
    ];

    protected $casts = [
        'data'      => 'array',
        'is_active' => 'boolean',
    ];

    /* RELATIONS */
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function translations()
    {
        return $this->hasMany(PageTranslation::class);
    }

    public function translation(string $locale)
    {
        return $this->translations()->where('locale', $locale)->where('status', 'done')->first();
    }

    /**
     * data JSON içinden doğrudan erişim
     * Örnek: $page->hero, $page->features, $page->contact_info
     */
    public function getData(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }
}
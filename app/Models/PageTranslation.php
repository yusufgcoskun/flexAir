<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageTranslation extends Model
{
    protected $fillable = [
        'page_id',
        'locale',
        'slug',
        'title',
        'data',
        'meta_title',
        'meta_description',
        'status',
        'translated_at',
    ];

    protected $casts = [
        'data'          => 'array',
        'translated_at' => 'datetime',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * data JSON içinden doğrudan erişim — Page::getData ile aynı imza
     */
    public function getData(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }
}
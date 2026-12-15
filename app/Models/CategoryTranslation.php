<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryTranslation extends Model
{
    protected $fillable = [
        'category_id', 'locale', 'slug', 'name', 'description',
        'meta_title', 'meta_description',
        'status', 'translated_at',
    ];

    protected $casts = [
        'translated_at' => 'datetime',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
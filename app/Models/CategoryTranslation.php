<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryTranslation extends Model
{
    use SoftDeletes;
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
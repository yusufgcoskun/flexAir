<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductTranslation extends Model
{
    protected $fillable = [
        'product_id', 'locale', 'slug', 'name',
        'short_description', 'description', 'specifications',
        'meta_title', 'meta_description',
        'status', 'translated_at',
    ];

    protected $casts = [
        'specifications' => 'array',
        'translated_at'  => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
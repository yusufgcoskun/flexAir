<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasUniqueSlug;

    protected $fillable = [
        'name', 'slug', 'description',
        'meta_title', 'meta_description',
        'sort_order', 'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function translations()
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    public function translation(string $locale)
    {
        return $this->translations()->where('locale', $locale)->where('status', 'done')->first();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
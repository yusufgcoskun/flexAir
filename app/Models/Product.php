<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use App\Models\Concerns\HasUniqueSlug;

class Product extends Model
{
    use SoftDeletes, HasUniqueSlug;

    protected $fillable = [
        'sku', 'name', 'slug', 'short_description', 'description',
        'meta_title', 'meta_description',
        'price_pence', 'vat_rate', 'weight_grams',
        'specifications',
        'stock_on_hand', 'low_stock_threshold',
        'is_active', 'sort_order','category_id',
    ];

    protected $casts = [
        'specifications'      => 'array',
        'price_pence'         => 'integer',
        'vat_rate'            => 'decimal:2',
        'weight_grams'        => 'integer',
        'stock_on_hand'       => 'integer',
        'low_stock_threshold' => 'integer',
        'is_active'           => 'boolean',
    ];

    // Stok sayısı hiçbir JSON çıktısına girmez.
    // Admin controller'ı gerektiğinde ->makeVisible('stock_on_hand') ile açar.
    protected $hidden = ['stock_on_hand', 'low_stock_threshold'];

    // Müşteri sadece "satın alınabilir mi" bilgisini görür.
    protected $appends = ['in_stock'];

    protected static function booted()
    {
        // Ürün kalıcı silinirse resimleri (dosyalar dahil) tek tek silinir
        static::forceDeleting(function ($product) {
            $product->images()->get()->each->delete();
        });
    }

    public function translations()
    {
        return $this->hasMany(ProductTranslation::class);
    }

    public function translation(string $locale)
    {
        return $this->translations()->where('locale', $locale)->where('status', 'done')->first();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getInStockAttribute(): bool
    {
        return ($this->attributes['stock_on_hand'] ?? 0) > 0;
    }

    public function getPriceFormattedAttribute(): string
    {
        return '£' . number_format($this->price_pence / 100, 2);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function coupons()
    {
        return $this->belongsToMany(Coupon::class);
    }
}
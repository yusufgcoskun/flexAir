<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id', 'file_name', 'original_name',
        'path', 'medium_path', 'thumb_path',
        'mime_type', 'size', 'width', 'height',
        'alt_text', 'sort_order',
    ];

    protected $appends = ['url', 'medium_url', 'thumb_url'];

    protected static function booted()
    {
        // Kayıt silinince üç boyuttaki dosya da diskten silinir
        static::deleting(function ($image) {
            Storage::disk('public')->delete(
                array_filter([$image->path, $image->medium_path, $image->thumb_path])
            );
        });
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    public function getMediumUrlAttribute(): string
    {
        return asset('storage/' . $this->medium_path);
    }

    public function getThumbUrlAttribute(): string
    {
        return asset('storage/' . $this->thumb_path);
    }
}
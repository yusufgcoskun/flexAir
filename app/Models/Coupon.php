<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Coupon extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'description',
        'type',
        'value',
        'min_order_pence',
        'max_discount_pence',
        'usage_limit',
        'per_user_limit',
        'used_count',
        'applies_to_all',
        'first_order_only',
        'is_combinable',
        'is_active',
        'starts_at',
        'expires_at',
    ];

    protected $casts = [
        'value'              => 'integer',
        'min_order_pence'    => 'integer',
        'max_discount_pence' => 'integer',
        'usage_limit'        => 'integer',
        'per_user_limit'     => 'integer',
        'used_count'         => 'integer',
        'applies_to_all'     => 'boolean',
        'first_order_only'   => 'boolean',
        'is_combinable'      => 'boolean',
        'is_active'          => 'boolean',
        'starts_at'          => 'datetime',
        'expires_at'         => 'datetime',
    ];

    // Kodu her zaman büyük harf kaydet
    public function setCodeAttribute(string $value): void
    {
        $this->attributes['code'] = strtoupper(trim($value));
    }

    public function products()
    {
        return $this->belongsToMany(Product::class);
    }

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function isValid(int $cartTotalPence = 0, ?int $userId = null): bool
    {
        if (! $this->is_active) return false;
        if ($this->starts_at && now()->lt($this->starts_at)) return false;
        if ($this->expires_at && now()->gt($this->expires_at)) return false;
        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) return false;
        if ($this->min_order_pence !== null && $cartTotalPence < $this->min_order_pence) return false;

        if ($userId !== null && $this->per_user_limit !== null) {
            $usedByUser = $this->usages()->where('user_id', $userId)->count();
            if ($usedByUser >= $this->per_user_limit) return false;
        }

        return true;
    }

    public function calculateDiscountPence(int $amountPence): int
    {
        if ($this->type === 'fixed') {
            return min($this->value, $amountPence);
        }

        $discount = (int) round($amountPence * ($this->value / 100));

        if ($this->max_discount_pence !== null) {
            $discount = min($discount, $this->max_discount_pence);
        }

        return min($discount, $amountPence);
    }
}
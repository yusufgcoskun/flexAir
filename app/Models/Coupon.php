<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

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

    /**
     * Kuponun geçerli olup olmadığını kontrol eder; geçersizse hata mesajı, geçerliyse null döner.
     */
    public function checkEligibility(int $cartTotalPence = 0, ?int $customerId = null, ?array $cartProductIds = null): ?string
    {
        if (! $this->is_active) {
            return 'This coupon is not active.';
        }

        if ($this->starts_at && now()->lt($this->starts_at)) {
            return 'This coupon is not active yet.';
        }

        if ($this->expires_at && now()->gt($this->expires_at)) {
            return 'This coupon has expired.';
        }

        if ($this->usage_limit !== null && $this->used_count >= $this->usage_limit) {
            return 'This coupon has reached its maximum usage limit.';
        }

        if ($this->min_order_pence !== null && $cartTotalPence < $this->min_order_pence) {
            return 'A minimum order of £' . number_format($this->min_order_pence / 100, 2) . ' is required for this coupon.';
        }

        if ($customerId !== null) {
            $perCustomerLimit = $this->per_user_limit ?? 1;
            $usedByCustomer = $this->usages()->where('customer_id', $customerId)->count();

            if ($usedByCustomer >= $perCustomerLimit) {
                return 'You have already used this coupon.';
            }

            if ($this->first_order_only && Schema::hasTable('orders')) {
                $hasPriorOrders = DB::table('orders')->where('customer_id', $customerId)->exists();
                if ($hasPriorOrders) {
                    return 'This coupon is valid for first orders only.';
                }
            }
        }

        if (! $this->applies_to_all && $cartProductIds !== null) {
            $allowedIds = $this->relationLoaded('products')
                ? $this->products->pluck('id')->all()
                : $this->products()->pluck('products.id')->all();

            if (empty(array_intersect($cartProductIds, $allowedIds))) {
                return 'This coupon does not apply to the selected products.';
            }
        }

        return null;
    }

    public function isValid(int $cartTotalPence = 0, ?int $customerId = null, ?array $cartProductIds = null): bool
    {
        return $this->checkEligibility($cartTotalPence, $customerId, $cartProductIds) === null;
    }

    public function calculateDiscountPence(int $eligibleAmountPence): int
    {
        if ($eligibleAmountPence <= 0) {
            return 0;
        }

        if ($this->type === 'fixed') {
            return min($this->value, $eligibleAmountPence);
        }

        $discount = (int) round($eligibleAmountPence * ($this->value / 100));

        if ($this->max_discount_pence !== null) {
            $discount = min($discount, $this->max_discount_pence);
        }

        return min($discount, $eligibleAmountPence);
    }

    /**
     * Sepet kalemlerine göre (applies_to_all = false ise sadece izinli ürünler üzerinden) indirimi hesaplar.
     * $items: [['product_id' => int, 'subtotal_pence' => int], ...]
     */
    public function calculateCartDiscountPence(array $items): int
    {
        if ($this->applies_to_all) {
            $eligibleSubtotal = array_sum(array_column($items, 'subtotal_pence'));
            return $this->calculateDiscountPence($eligibleSubtotal);
        }

        $allowedIds = $this->relationLoaded('products')
            ? $this->products->pluck('id')->all()
            : $this->products()->pluck('products.id')->all();

        $eligibleSubtotal = 0;
        foreach ($items as $item) {
            if (in_array((int) ($item['product_id'] ?? 0), $allowedIds, true)) {
                $eligibleSubtotal += (int) ($item['subtotal_pence'] ?? 0);
            }
        }

        return $this->calculateDiscountPence($eligibleSubtotal);
    }

    /**
     * Ödeme / sipariş anında yarış durumlarını (double-click) önleyerek kuponu müşteri adına kullanır.
     */
    public function redeemForCustomer(int $customerId, int $cartTotalPence, int $discountPence, ?int $orderId = null, ?array $cartProductIds = null): CouponUsage
    {
        return DB::transaction(function () use ($customerId, $cartTotalPence, $discountPence, $orderId, $cartProductIds) {
            /** @var self $locked */
            $locked = static::whereKey($this->id)->lockForUpdate()->firstOrFail();

            $error = $locked->checkEligibility($cartTotalPence, $customerId, $cartProductIds);
            if ($error !== null) {
                throw ValidationException::withMessages(['code' => [$error]]);
            }

            $usage = $locked->usages()->create([
                'customer_id'    => $customerId,
                'order_id'       => $orderId,
                'discount_pence' => $discountPence,
            ]);

            $locked->increment('used_count');

            return $usage;
        });
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CouponController extends Controller
{
    // Admin: Tüm kuponları listele
    public function index(Request $request)
    {
        $query = Coupon::with('products:id,name,sku')
            ->withCount('usages')
            ->latest();

        $search = is_string($request->query('search')) ? trim($request->query('search')) : '';
        $status = $request->query('status');

        if ($search !== '') {
            $term = '%' . addcslashes($search, '%_\\') . '%';
            $query->where(fn ($q) => $q->where('code', 'like', $term)->orWhere('description', 'like', $term));
        }

        if ($status === 'active') {
            $query->where('is_active', true)->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()));
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'expired') {
            $query->whereNotNull('expires_at')->where('expires_at', '<', now());
        }

        return $request->has('page')
            ? $query->paginate(config('const.per_page', 10))
            : $query->get();
    }

    // Admin: Tek kupon detayı ve kullanım geçmişi
    public function show($id)
    {
        return Coupon::with([
            'products:id,name,sku',
            'usages' => fn ($q) => $q->latest(),
            'usages.customer:id,name,email',
        ])
            ->withCount('usages')
            ->findOrFail($id);
    }

    // Admin: Yeni kupon oluştur
    public function store(Request $request)
    {
        if ($request->has('code')) {
            $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        }

        $validated = $request->validate([
            'code'               => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\-_]+$/', Rule::unique('coupons', 'code')],
            'description'        => ['nullable', 'string', 'max:255', 'not_regex:/<[^>]*>/'],
            'type'               => ['required', Rule::in(['fixed', 'percent'])],
            'value'              => ['required', 'integer', 'min:1', function ($attr, $val, $fail) use ($request) {
                if ($request->input('type') === 'percent' && (int) $val > 100) {
                    $fail('Percentage discount cannot exceed 100%.');
                }
            }],
            'min_order_pence'    => ['nullable', 'integer', 'min:0'],
            'max_discount_pence' => ['nullable', 'integer', 'min:0'],
            'usage_limit'        => ['nullable', 'integer', 'min:1'],
            'per_user_limit'     => ['nullable', 'integer', 'min:1'],
            'applies_to_all'     => ['boolean'],
            'first_order_only'   => ['boolean'],
            'is_combinable'      => ['boolean'],
            'is_active'          => ['boolean'],
            'starts_at'          => ['nullable', 'date'],
            'expires_at'         => ['nullable', 'date', 'after_or_equal:starts_at'],
            'product_ids'        => ['nullable', 'array'],
            'product_ids.*'      => ['integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
        ], [
            'code.regex' => 'Coupon code may only contain letters, numbers, hyphens (-), and underscores (_).',
        ]);

        $appliesToAll = $validated['applies_to_all'] ?? true;

        // Her müşteri varsayılan olarak sadece 1 kez kullanabilir
        $validated['per_user_limit'] = $validated['per_user_limit'] ?? 1;

        $productIds = $validated['product_ids'] ?? [];
        unset($validated['product_ids']);

        $coupon = Coupon::create($validated);

        if (! $appliesToAll && ! empty($productIds)) {
            $coupon->products()->sync($productIds);
        }

        return response()->json([
            'message' => 'Coupon created successfully.',
            'data'    => $coupon->load('products:id,name,sku')->loadCount('usages'),
        ], 201);
    }

    // Admin: Kupon güncelle
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        if ($request->has('code')) {
            $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);
        }

        $validated = $request->validate([
            'code'               => ['sometimes', 'required', 'string', 'max:50', 'regex:/^[A-Z0-9\-_]+$/', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'description'        => ['nullable', 'string', 'max:255', 'not_regex:/<[^>]*>/'],
            'type'               => ['sometimes', 'required', Rule::in(['fixed', 'percent'])],
            'value'              => ['sometimes', 'required', 'integer', 'min:1'],
            'min_order_pence'    => ['nullable', 'integer', 'min:0'],
            'max_discount_pence' => ['nullable', 'integer', 'min:0'],
            'usage_limit'        => ['nullable', 'integer', 'min:1'],
            'per_user_limit'     => ['nullable', 'integer', 'min:1'],
            'applies_to_all'     => ['boolean'],
            'first_order_only'   => ['boolean'],
            'is_combinable'      => ['boolean'],
            'is_active'          => ['boolean'],
            'starts_at'          => ['nullable', 'date'],
            'expires_at'         => ['nullable', 'date', 'after_or_equal:starts_at'],
            'product_ids'        => ['nullable', 'array'],
            'product_ids.*'      => ['integer', Rule::exists('products', 'id')->whereNull('deleted_at')],
        ], [
            'code.regex' => 'Coupon code may only contain letters, numbers, hyphens (-), and underscores (_).',
        ]);

        $effectiveType  = $validated['type'] ?? $coupon->type;
        $effectiveValue = $validated['value'] ?? $coupon->value;
        if ($effectiveType === 'percent' && (int) $effectiveValue > 100) {
            throw ValidationException::withMessages([
                'value' => ['Percentage discount cannot exceed 100%.'],
            ]);
        }

        $effectiveAppliesToAll = array_key_exists('applies_to_all', $validated)
            ? $validated['applies_to_all']
            : $coupon->applies_to_all;

        $hasProductIds = array_key_exists('product_ids', $validated);
        $productIds    = $validated['product_ids'] ?? [];
        unset($validated['product_ids']);

        $coupon->update($validated);

        if ($effectiveAppliesToAll) {
            $coupon->products()->detach();
        } elseif ($hasProductIds) {
            $coupon->products()->sync($productIds);
        }

        return response()->json([
            'message' => 'Coupon updated successfully.',
            'data'    => $coupon->fresh()->load('products:id,name,sku')->loadCount('usages'),
        ]);
    }

    // Admin: Kupon sil (SoftDelete)
    public function destroy($id)
    {
        Coupon::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Coupon deleted successfully.',
        ]);
    }

    // Customer: Sepette kupon kodu doğrula ve indirimi hesapla
    public function check(Request $request)
    {
        $validated = $request->validate([
            'code'               => ['required', 'string', 'max:50'],
            'cart_total_pence'   => ['nullable', 'integer', 'min:0'],
            'items'              => ['nullable', 'array'],
            'items.*.product_id' => ['required_with:items', 'integer'],
            'items.*.quantity'   => ['required_with:items', 'integer', 'min:1'],
        ]);

        $customer = auth('customer')->user();
        $code     = strtoupper(trim($validated['code']));

        $coupon = Coupon::with('products:id')->where('code', $code)->first();

        if (! $coupon) {
            return response()->json([
                'valid'   => false,
                'message' => 'Invalid coupon code.',
            ], 422);
        }

        $cartItems      = [];
        $cartProductIds = null;
        $cartTotalPence = (int) ($validated['cart_total_pence'] ?? 0);

        // Sepet kalemleri gönderildiyse fiyatları veritabanından güvenli şekilde hesapla
        if (! empty($validated['items'])) {
            $requestedQty = [];
            foreach ($validated['items'] as $row) {
                $pid = (int) $row['product_id'];
                $requestedQty[$pid] = ($requestedQty[$pid] ?? 0) + (int) $row['quantity'];
            }

            $products = Product::active()->whereIn('id', array_keys($requestedQty))->get(['id', 'price_pence']);
            $cartTotalPence = 0;
            $cartProductIds = [];

            foreach ($products as $prod) {
                $subtotal = $prod->price_pence * $requestedQty[$prod->id];
                $cartTotalPence += $subtotal;
                $cartProductIds[] = $prod->id;
                $cartItems[] = [
                    'product_id'     => $prod->id,
                    'subtotal_pence' => $subtotal,
                ];
            }
        } elseif (! $coupon->applies_to_all) {
            return response()->json([
                'valid'   => false,
                'message' => 'Basket items are required to validate this product-specific coupon.',
            ], 422);
        }

        $error = $coupon->checkEligibility($cartTotalPence, $customer?->id, $cartProductIds);

        if ($error !== null) {
            return response()->json([
                'valid'   => false,
                'message' => $error,
            ], 422);
        }

        $discountPence = ! empty($cartItems)
            ? $coupon->calculateCartDiscountPence($cartItems)
            : $coupon->calculateDiscountPence($cartTotalPence);

        $finalTotalPence = max(0, $cartTotalPence - $discountPence);

        return response()->json([
            'valid'                 => true,
            'message'               => 'Coupon applied successfully.',
            'coupon'                => [
                'code'        => $coupon->code,
                'type'        => $coupon->type,
                'value'       => $coupon->value,
                'description' => $coupon->description,
            ],
            'discount_pence'        => $discountPence,
            'discount_formatted'    => '£' . number_format($discountPence / 100, 2),
            'final_total_pence'     => $finalTotalPence,
            'final_total_formatted' => '£' . number_format($finalTotalPence / 100, 2),
        ]);
    }
}

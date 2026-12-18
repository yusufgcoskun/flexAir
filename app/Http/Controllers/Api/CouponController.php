<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CouponController extends Controller
{
    // Tüm kuponları listele
    public function index()
    {
        $coupons = Coupon::with('products:id,name,sku')
            ->withCount('usages')
            ->latest()
            ->paginate(20);

        if ($coupons->isEmpty()) {
            return response()->json(['message' => 'No coupons found.'], 404);
        }else {
            return response()->json($coupons, 200);
        }
    }

    // Tek kupon detayı
    public function show($id)
    {
        $coupon = Coupon::with('products:id,name,sku')
            ->with(['usages.user:id,name,email'])
            ->findOrFail($id);
        
            if (!$coupon) {
                return response()->json(['error' => 'Coupon not found!'], 404);
            }else {
                return response()->json($coupon,200);
            }
    }

    // Yeni kupon oluştur
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'               => ['required', 'string', 'max:50', Rule::unique('coupons', 'code')],
            'description'        => ['nullable', 'string', 'max:255'],
            'type'               => ['required', Rule::in(['fixed', 'percent'])],
            'value'              => ['required', 'integer', 'min:1', function ($attr, $val, $fail) use ($request) {
                if ($request->type === 'percent' && $val > 100) {
                    $fail('Yüzdelik indirim 100\'den büyük olamaz.');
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
            'product_ids.*'      => ['integer', 'exists:products,id'],
        ]);

        // Eğer kullanıcı limiti gönderilmediyse varsayılan 1 yap
        $validated['per_user_limit'] = $validated['per_user_limit'] ?? 1;

        $coupon = Coupon::create($validated);

        // Eğer tüm ürünlerde geçerli değilse seçili ürünleri bağla
        if (! ($validated['applies_to_all'] ?? true) && ! empty($validated['product_ids'])) {
            $coupon->products()->sync($validated['product_ids']);
        }

        return response()->json([
            'message' => 'Coupon created successfully.',
            'data'    => $coupon->load('products:id,name,sku'),
        ], 201);
    }

    // Kupon güncelle
    public function update(Request $request, $id)
    {
        $coupon = Coupon::findOrFail($id);

        if (!$coupon) {
            return response()->json(['error' => 'Coupon not found!'], 404);
        }
   
        $validated = $request->validate([
            'code'               => ['sometimes', 'string', 'max:50', Rule::unique('coupons', 'code')->ignore($coupon->id)],
            'description'        => ['nullable', 'string', 'max:255'],
            'type'               => ['sometimes', Rule::in(['fixed', 'percent'])],
            'value'              => ['sometimes', 'integer', 'min:1'],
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
            'product_ids.*'      => ['integer', 'exists:products,id'],
        ]);

        $coupon->update($validated);

        if ($request->has('applies_to_all') && $validated['applies_to_all']) {
            // Tüm ürünlere çevrildiyse eski ürün bağlantılarını temizle
            $coupon->products()->detach();
        } elseif ($request->has('product_ids')) {
            $coupon->products()->sync($validated['product_ids'] ?? []);
        }

        return response()->json([
            'message' => 'Coupon updated successfully.',
            'data'    => $coupon->load('products:id,name,sku'),
        ]);
    }

    // Kupon sil (SoftDelete)
    public function destroy($id)
    {
        $coupon = Coupon::findOrFail($id);

        if (!$coupon) {
            return response()->json(['error' => 'Coupon not found!'], 404);
        }

        $coupon->delete();

        return response()->json([
            'message' => 'Coupon deleted successfully.',
        ]);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    // Admin yanıtlarında stok görünür (modelde $hidden olduğu için burada açıyoruz)
    private const ADMIN_FIELDS = ['stock_on_hand', 'low_stock_threshold'];

    public function index()
    {
        return Product::withCount('images')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->makeVisible(self::ADMIN_FIELDS);
    }

    public function show($id)
    {
        $product = Product::with('images')->findOrFail($id);

        return $product->makeVisible(self::ADMIN_FIELDS);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sku'                 => 'required|string|max:100|regex:/^[a-zA-Z0-9\-]+$/|unique:products,sku',
            'price_pence'         => 'required|integer|min:0',
            'vat_rate'            => 'sometimes|numeric|min:0|max:99.99',
            'weight_grams'        => 'sometimes|integer|min:0',
            'name'                => 'required|string|max:255|not_regex:/<[^>]*>/',
            'slug'                => 'nullable|string|max:255',
            'short_description'   => 'nullable|string|not_regex:/<[^>]*>/',
            'description'         => 'nullable|string|not_regex:/<[^>]*>/',
            'meta_title'          => 'nullable|string|max:255|not_regex:/<[^>]*>/',
            'meta_description'    => 'nullable|string|not_regex:/<[^>]*>/',
            'specifications'      => 'nullable|array',
            'stock_on_hand'       => 'sometimes|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'is_active'           => 'boolean',
            'sort_order'          => 'sometimes|integer|min:0',
        ]);

        if (filled($validated['slug'] ?? null)) {
            // Elle yazıldı: temizle, doluysa hata ver
            $slug = Product::normalizeSlug($validated['slug']);

            if ($slug === '' || Product::withTrashed()->where('slug', $slug)->exists()) {
                throw ValidationException::withMessages([
                    'slug' => ['This slug is invalid or already in use.'],
                ]);
            }

            $validated['slug'] = $slug;
        } else {
            // Boş bırakıldı: isimden üret, doluysa -1, -2 ekle
            $validated['slug'] = Product::makeSlug(null, $validated['name']);
        }

        $product = Product::create($validated);

        return response()->json([
            'message' => 'Product created.',
            'product' => $product->makeVisible(self::ADMIN_FIELDS),
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'sku'                 => 'sometimes|required|string|max:100|regex:/^[a-zA-Z0-9\-]+$/|unique:products,sku,' . $id,
            'price_pence'         => 'sometimes|required|integer|min:0',
            'vat_rate'            => 'sometimes|numeric|min:0|max:99.99',
            'weight_grams'        => 'sometimes|integer|min:0',
            'name'                => 'sometimes|required|string|max:255|not_regex:/<[^>]*>/',
            'slug'                => 'sometimes|required|string|max:255',
            'short_description'   => 'nullable|string|not_regex:/<[^>]*>/',
            'description'         => 'nullable|string|not_regex:/<[^>]*>/',
            'meta_title'          => 'nullable|string|max:255|not_regex:/<[^>]*>/',
            'meta_description'    => 'nullable|string|not_regex:/<[^>]*>/',
            'specifications'      => 'nullable|array',
            'stock_on_hand'       => 'sometimes|integer|min:0',
            'low_stock_threshold' => 'nullable|integer|min:0',
            'is_active'           => 'boolean',
            'sort_order'          => 'sometimes|integer|min:0',
        ]);

        if (array_key_exists('slug', $validated)) {
            $slug = Product::normalizeSlug($validated['slug']);

            $taken = Product::withTrashed()
                ->where('slug', $slug)
                ->where('id', '!=', $id)
                ->exists();

            if ($slug === '' || $taken) {
                throw ValidationException::withMessages([
                    'slug' => ['This slug is invalid or already in use.'],
                ]);
            }

            $validated['slug'] = $slug;
        }

        $product->update($validated);

        return response()->json([
            'message' => 'Product updated.',
            'product' => $product->fresh()->makeVisible(self::ADMIN_FIELDS),
        ]);
    }

    public function toggleActive($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);

        return response()->json([
            'message'   => 'Product status updated.',
            'is_active' => $product->is_active,
        ]);
    }

    public function destroy($id)
    {
        // Soft delete: eski siparişler ürüne bağlı kalabilsin
        Product::findOrFail($id)->delete();

        return response()->json(['message' => 'Product deleted.']);
    }
}
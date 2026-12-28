<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\FileUploadService;
use App\Services\TranslationService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Admin yanıtlarında stok görünür (modelde $hidden olduğu için burada açıyoruz)
    private const ADMIN_FIELDS = ['stock_on_hand', 'low_stock_threshold'];

    public function index(Request $request)
    {
        $query = Product::with([
                'images',
                'category:id,parent_id,name',
                'category.parent:id,name',
                'coupons:id,code,type,value,applies_to_all,is_active',
            ])
            ->withCount('images')
            ->orderBy('sort_order')
            ->orderBy('name');

        $this->applyFilters($query, $request);

        // ?page verilirse sayfalı döner, verilmezse hepsi (eski davranış)
        if ($request->has('page')) {
            $products = $query->paginate(config('const.per_page', 10));
            $products->getCollection()->each->makeVisible(self::ADMIN_FIELDS);

            return $products;
        }

        return $query->get()->makeVisible(self::ADMIN_FIELDS);
    }

    private function applyFilters($query, Request $request): void
    {
        $search   = $request->query('search');
        $search   = is_string($search) ? trim($search) : '';
        $category = $request->query('category');
        $status   = $request->query('status');

        if ($search !== '') {
            // % ve _ karakterleri düz metin olarak aranır
            $term = '%' . addcslashes($search, '%_\\') . '%';
            $query->where(fn ($q) => $q->where('name', 'like', $term)->orWhere('sku', 'like', $term));
        }

        if ($category === 'none') {
            // Kategorisi olmayan veya kategorisi silinmiş ürünler
            $query->whereDoesntHave('category');
        } elseif (is_string($category) && ctype_digit($category)) {
            $catId = (int) $category;
            $query->where(function ($q) use ($catId) {
                $q->where('category_id', $catId)
                  ->orWhereHas('category', fn ($cq) => $cq->where('parent_id', $catId));
            });
        }

        if ($status === 'active' || $status === 'inactive') {
            $query->where('is_active', $status === 'active');
        }
    }

    public function show($id)
    {
        $product = Product::with([
            'images',
            'category:id,name',
            'coupons:id,code,type,value,applies_to_all,is_active',
        ])->findOrFail($id);

        return $product->makeVisible(self::ADMIN_FIELDS);
    }

    public function store(Request $request, TranslationService $translator)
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
            'category_id'         => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'coupon_ids'          => ['nullable', 'array'],
            'coupon_ids.*'        => ['integer', Rule::exists('coupons', 'id')->whereNull('deleted_at')],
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

        $hasCouponIds = array_key_exists('coupon_ids', $validated);
        $couponIds    = $validated['coupon_ids'] ?? [];
        unset($validated['coupon_ids']);

        $product = Product::create($validated);

        if ($hasCouponIds && ! empty($couponIds)) {
            $specificCouponIds = Coupon::whereIn('id', $couponIds)
                ->where('applies_to_all', false)
                ->pluck('id')
                ->all();
            $product->coupons()->sync($specificCouponIds);
        }

        $translator->dispatchTranslationsForProduct($product->id);

        return response()->json([
            'message'                => 'Product created.',
            'product'                => $product->load('coupons:id,code,type,value,applies_to_all,is_active')->makeVisible(self::ADMIN_FIELDS),
            'translation_dispatched' => true,
        ], 201);
    }

    public function update(Request $request, $id, TranslationService $translator)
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
            'category_id'         => ['nullable', 'integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'coupon_ids'          => ['nullable', 'array'],
            'coupon_ids.*'        => ['integer', Rule::exists('coupons', 'id')->whereNull('deleted_at')],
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

        $hasCouponIds = array_key_exists('coupon_ids', $validated);
        $couponIds    = $validated['coupon_ids'] ?? [];
        unset($validated['coupon_ids']);

        // Translation job: only dispatch if translatable text fields changed
        $translatableFields = ['name', 'short_description', 'description', 'specifications', 'meta_title', 'meta_description'];

        $product->fill($validated);
        $needsTranslation = $product->isDirty($translatableFields);
        $product->save();

        if ($hasCouponIds) {
            $specificCouponIds = empty($couponIds)
                ? []
                : Coupon::whereIn('id', $couponIds)->where('applies_to_all', false)->pluck('id')->all();
            $product->coupons()->sync($specificCouponIds);
        }

        if ($needsTranslation) {
            $translator->dispatchTranslationsForProduct($product->id);
        }

        return response()->json([
            'message'                => 'Product updated.',
            'product'                => $product->fresh()->load('coupons:id,code,type,value,applies_to_all,is_active')->makeVisible(self::ADMIN_FIELDS),
            'translation_dispatched' => $needsTranslation,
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

    //PRODUCT IMAGE
    
    
    public function storeImage(Request $request, FileUploadService $uploader, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'file'     => 'required_without:files|image|mimes:jpeg,png,jpg,webp|max:10240',
            'files'    => 'required_without:file|array|max:10',
            'files.*'  => 'image|mimes:jpeg,png,jpg,webp|max:10240',
            'alt_text' => 'nullable|string|max:255|not_regex:/<[^>]*>/',
        ]);

        // file = tek dosya (eskisi gibi), files[] = toplu yükleme
        $bulk  = $request->hasFile('files');
        $files = $bulk ? $request->file('files') : [$request->file('file')];

        $images = [];
        $failed = [];
        $count  = ProductImage::where('product_id', $product->id)->count();

        // Dosyalar gönderildiği sırayla, tek tek işlenir (sıra ve adlandırma tutarlı kalır)
        foreach ($files as $file) {
            if ($count >= 10) {
                $failed[] = [
                    'name'  => $file->getClientOriginalName(),
                    'error' => 'A product can have at most 10 images.',
                ];
                continue;
            }

            try {
                $images[] = $this->saveProductImage($product, $uploader, $file, $bulk ? null : $request->input('alt_text'));
                $count++;
            } catch (\Exception $e) {
                $failed[] = [
                    'name'  => $file->getClientOriginalName(),
                    'error' => $e->getMessage(),
                ];
            }
        }

        // Tek dosya: eski yanıt biçimi
        if (!$bulk) {
            if ($failed) {
                return response()->json(['error' => $failed[0]['error']], 422);
            }

            return response()->json(['message' => 'Product image uploaded.', 'image' => $images[0]], 201);
        }

        // Toplu: yüklenenler ve yüklenemeyenler birlikte döner
        return response()->json([
            'message' => count($images) . ' image(s) uploaded.',
            'images'  => $images,
            'failed'  => $failed,
        ], $images ? 201 : 422);
    }

    private function saveProductImage(Product $product, FileUploadService $uploader, $file, ?string $altText): ProductImage
    {
        $data = $uploader->uploadProductImage($file);

        try {
            return ProductImage::create($data + [
                'product_id' => $product->id,
                'alt_text'   => $altText,
                'sort_order' => (int) ProductImage::where('product_id', $product->id)->max('sort_order') + 1,
            ]);
        } catch (\Throwable $e) {
            // Kayıt açılamazsa dosyalar yetim kalmasın
            Storage::disk('public')->delete([$data['path'], $data['medium_path'], $data['thumb_path']]);
            report($e);
            throw new \RuntimeException('Could not save the image record.');
        }
    }

    public function updateImage(Request $request, $id, $imageId)
    {
        // Resim bu ürüne ait değilse 404: başka ürünün resmine dokunulamaz
        $image = ProductImage::where('product_id', $id)->findOrFail($imageId);

        $validated = $request->validate([
            'alt_text'   => 'nullable|string|max:255|not_regex:/<[^>]*>/',
            'sort_order' => 'sometimes|integer|min:0',
        ]);

        $image->update($validated);

        return response()->json(['message' => 'Product image updated.', 'image' => $image->fresh()]);
    }

    public function destroyImage($id, $imageId)
    {
        // Modeldeki deleting olayı üç dosyayı da diskten siler
        ProductImage::where('product_id', $id)->findOrFail($imageId)->delete();

        return response()->json(['message' => 'Product image deleted.']);
    }
}
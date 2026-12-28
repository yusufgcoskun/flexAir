<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ShopProductController extends Controller
{
    // GET /api/shop/products?locale=tr
    public function index(Request $request)
    {
        $locale = $request->query('locale', 'en');

        $translationFilter = fn ($q) => $q->where('locale', $locale)->where('status', 'done');

        $products = Product::active()
            ->with([
                'images',
                'translations'                 => $translationFilter,
                'category.translations'        => $translationFilter,
                'category.parent.translations' => $translationFilter,
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $p) => $this->listItem($p, $locale));

        $categories = Category::active()
            ->roots()
            ->with([
                'translations' => $translationFilter,
                'children'     => fn ($q) => $q->active()
                    ->with(['translations' => $translationFilter])
                    ->orderBy('sort_order')
                    ->orderBy('name'),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (Category $c) use ($locale) {
                $ct = $locale !== 'en' ? $c->translations->first() : null;

                return [
                    'id'       => $c->id,
                    'slug'     => $c->slug,
                    'name'     => $ct?->name ?: $c->name,
                    'children' => $c->children->map(function (Category $sub) use ($locale, $c) {
                        $st = $locale !== 'en' ? $sub->translations->first() : null;
                        return [
                            'id'          => $sub->id,
                            'parent_slug' => $c->slug,
                            'slug'        => $sub->slug,
                            'name'        => $st?->name ?: $sub->name,
                        ];
                    })->values(),
                ];
            });

        return response()->json([
            'products'   => $products,
            'categories' => $categories,
        ]);
    }

    // GET /api/shop/products/{slug}?locale=tr
    public function show(Request $request, string $slug)
    {
        $locale = $request->query('locale', 'en');
        $translationFilter = fn ($q) => $q->where('locale', $locale)->where('status', 'done');

        $product = Product::active()
            ->with([
                'images',
                'translations'                 => $translationFilter,
                'category.translations'        => $translationFilter,
                'category.parent.translations' => $translationFilter,
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['product' => $this->detail($product, $locale)]);
    }

    private function listItem(Product $p, string $locale = 'en'): array
    {
        $t = $locale !== 'en' ? $p->translations->first() : null;

        $cat = ($p->category && $p->category->is_active) ? $p->category : null;
        if ($cat && $cat->parent_id && (! $cat->parent || ! $cat->parent->is_active)) {
            $cat = null;
        }

        $catData = null;
        if ($cat) {
            $catTrans    = $locale !== 'en' ? $cat->translations->first() : null;
            $parent      = $cat->parent;
            $parentTrans = ($parent && $locale !== 'en') ? $parent->translations->first() : null;

            $catData = [
                'id'          => $cat->id,
                'slug'        => $cat->slug,
                'name'        => $catTrans?->name ?: $cat->name,
                'parent_id'   => $parent?->id,
                'parent_slug' => $parent?->slug,
                'parent_name' => $parent ? ($parentTrans?->name ?: $parent->name) : null,
            ];
        }

        return [
            'id'                => $p->id,
            'slug'              => $p->slug,
            'name'              => $t?->name ?: $p->name,
            'short_description' => $t?->short_description ?? $p->short_description,
            'price_pence'       => $p->price_pence,
            'price_formatted'   => $p->price_formatted,
            'in_stock'          => $p->in_stock,
            'category'          => $catData,
            'cover'             => $this->image($p->images->first()),
        ];
    }

    private function detail(Product $p, string $locale = 'en'): array
    {
        $t = $locale !== 'en' ? $p->translations->first() : null;

        return $this->listItem($p, $locale) + [
            'description'        => $t?->description ?? $p->description,
            'specifications'     => $t?->specifications ?? $p->specifications,
            'meta_title'         => $t?->meta_title ?? $p->meta_title,
            'meta_description'   => $t?->meta_description ?? $p->meta_description,
            'price_includes_vat' => true,
            'images'             => $p->images->map(fn ($img) => $this->image($img))->values(),
        ];
    }

    private function image(?ProductImage $img): ?array
    {
        if (!$img) {
            return null;
        }

        return [
            'url'        => $img->url,
            'medium_url' => $img->medium_url,
            'thumb_url'  => $img->thumb_url,
            'alt_text'   => $img->alt_text,
            'width'      => $img->width,
            'height'     => $img->height,
            'srcset'     => $img->srcset,
        ];
    }
}

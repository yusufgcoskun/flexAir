<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ShopProductController extends Controller
{
    // GET /api/shop/products?locale=tr
    public function index(Request $request)
    {
        $locale = $request->query('locale', 'en');

        $products = Product::active()
            ->with([
                'images',
                // Load only this locale's finished translation in 1 query (no N+1)
                'translations' => fn ($q) => $q->where('locale', $locale)->where('status', 'done'),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $p) => $this->listItem($p, $locale));

        return response()->json(['products' => $products]);
    }

    // GET /api/shop/products/{slug}?locale=tr
    public function show(Request $request, string $slug)
    {
        $locale = $request->query('locale', 'en');

        $product = Product::active()
            ->with([
                'images',
                'translations' => fn ($q) => $q->where('locale', $locale)->where('status', 'done'),
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['product' => $this->detail($product, $locale)]);
    }

    private function listItem(Product $p, string $locale = 'en'): array
    {
        $t = $locale !== 'en' ? $p->translations->first() : null;

        return [
            'id'                => $p->id,
            'slug'              => $p->slug,
            'name'              => $t?->name ?: $p->name,
            'short_description' => $t?->short_description ?? $p->short_description,
            'price_pence'       => $p->price_pence,
            'price_formatted'   => $p->price_formatted,
            'in_stock'          => $p->in_stock,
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
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;

class ShopProductController extends Controller
{
    // GET /api/shop/products
    public function index()
    {
        $products = Product::active()
            ->with('images')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Product $p) => $this->listItem($p));

        return response()->json(['products' => $products]);
    }

    // GET /api/shop/products/{slug}
    public function show(string $slug)
    {
        $product = Product::active()
            ->with('images')
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['product' => $this->detail($product)]);
    }

    private function listItem(Product $p): array
    {
        return [
            'id'                => $p->id,
            'slug'              => $p->slug,
            'name'              => $p->name,
            'short_description' => $p->short_description,
            'price_pence'       => $p->price_pence,
            'price_formatted'   => $p->price_formatted,
            'in_stock'          => $p->in_stock,   // stok adedi DEĞİL, sadece var/yok
            'cover'             => $this->image($p->images->first()),
        ];
    }

    private function detail(Product $p): array
    {
        return $this->listItem($p) + [
            'description'        => $p->description,
            'specifications'     => $p->specifications,
            'meta_title'         => $p->meta_title,
            'meta_description'   => $p->meta_description,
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
            'url'        => $img->url,          // büyük (zoom)
            'medium_url' => $img->medium_url,   // ürün detay
            'thumb_url'  => $img->thumb_url,    // liste / mobil
            'alt_text'   => $img->alt_text,
            'width'      => $img->width,
            'height'     => $img->height,
            'srcset'     => $img->srcset,
        ];
    }
}

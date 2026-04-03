<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Page;
use Illuminate\Support\Facades\Log;

class MenuController extends Controller
{
    
    // Slug fonksiyonu
    private function makeSlug($string){
        // 1. Türkçe karakter dönüşümü
        $turkish = ['ş','Ş','ı','İ','ç','Ç','ü','Ü','ö','Ö','ğ','Ğ'];
        $english = ['s','s','i','i','c','c','u','u','o','o','g','g'];
        $string = str_replace($turkish, $english, $string);

        // 2. normalize
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
        $string = preg_replace('/[\s-]+/', '-', $string);
        $slug = trim($string, '-');

        // 3. unique yap
        $original = $slug;
        $i = 1;

        while (Menu::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }

        return $slug;
    }

    /* MENU LIST */
    public function index()
    {
        return Menu::whereNull('parent_id')
            ->with(['childrenRecursive', 'page'])
            ->orderBy('order')
            ->get();
    }

    /* CREATE */
    public function store(Request $request){
        // Validation
        $validated = $request->validate([
            'title'      => 'required|string|max:50',
            'slug'       => 'nullable|string|max:50',
            'page_id'    => 'nullable|exists:pages,id',
            'url'        => 'nullable|url',
            'is_active'  => 'boolean'
        ], [
            'title.required' => 'Menü başlığı gereklidir.',
            'title.string'   => 'Menü başlığı metin olmalıdır.',
            'title.max'      => 'Menü başlığı en fazla 50 karakter olabilir.',
            'page_id.exists' => 'Seçilen sayfa geçersiz.',
            'url.url'        => 'Geçerli bir URL giriniz.',
        ]);

        // Slug üret (slug boşsa, title'dan oluştur)
        if (empty($validated['slug'])) {
            $validated['slug'] = $this->makeSlug($validated['title']);
        } else {
            $validated['slug'] = $this->makeSlug($validated['slug']);
        }

        // Menü oluştur
        $menu = Menu::create([
            'title'     => $validated['title'],
            'slug'      => $validated['slug'],
            'page_id'   => $validated['page_id'] ?? null,
            'url'       => $validated['url'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
            'order'     => Menu::max('order') + 1,
        ]);

        return response()->json(['Menü başarıyla oluşturuldu', 'menu' => $menu], 201);
    }

    /* UPDATE */
    public function update(Request $request, $id){
        $menu = Menu::findOrFail($id);

        // Validation
        $validated = $request->validate([
            'title'     => 'sometimes|required|string|max:50',
            'slug'      => 'nullable|string|max:50',
            'page_id'   => 'nullable|exists:pages,id',
            'url'       => 'nullable|url',
            'is_active' => 'boolean',
        ], [
            'title.required' => 'Menü başlığı gereklidir.',
            'title.string'   => 'Menü başlığı metin olmalıdır.',
            'title.max'      => 'Menü başlığı en fazla 50 karakter olabilir.',
            'page_id.exists' => 'Seçilen sayfa geçersiz.',
            'url.url'        => 'Geçerli bir URL giriniz.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | TITLE (sadece geldiyse güncelle)
        |--------------------------------------------------------------------------
        */
        if (array_key_exists('title', $validated)) {
            $menu->title = $validated['title'];
        }

        /*
        |--------------------------------------------------------------------------
        | SLUG (PATCH uyumlu)
        |--------------------------------------------------------------------------
        | - Hiç gelmediyse dokunma
        | - Boş geldiyse → title’dan üret
        | - Dolu geldiyse → onu kullan (unique + normalize)
        |--------------------------------------------------------------------------
        */
        if (array_key_exists('slug', $validated)) {

            if (empty($validated['slug'])) {
                $menu->slug = $this->makeSlug(
                    $validated['title'] ?? $menu->title,
                    $menu->id
                );
            } else {
                $menu->slug = $this->makeSlug(
                    $validated['slug'],
                    $menu->id
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | IS ACTIVE
        |--------------------------------------------------------------------------
        */
        if (array_key_exists('is_active', $validated)) {
            $menu->is_active = $validated['is_active'];
        }

        /*
        |--------------------------------------------------------------------------
        | PAGE & URL (birbirini override eder)
        |--------------------------------------------------------------------------
        */
        if (array_key_exists('page_id', $validated)) {
            $menu->page_id = $validated['page_id'];
        }

        if (array_key_exists('url', $validated)) {
            $menu->url = $validated['url'];
        }

        // Eğer page seçildiyse → url temizlenir
        if (!empty($validated['page_id'])) {
            $menu->url = null;
        }

        /*
        |--------------------------------------------------------------------------
        | KAYDET
        |--------------------------------------------------------------------------
        */
        $menu->save();

        return response()->json([
            'message' => 'Menü başarıyla güncellendi',
            'menu'    => $menu
        ]);
    }

    /* DELETE */
    public function destroy($id)
    {
        $this->deleteRecursive($id);

        return response()->json(['Menü başarıyla silindi']);
    }

    private function deleteRecursive($id)
    {
        $children = Menu::where('parent_id', $id)->get();

        foreach ($children as $child) {
            $this->deleteRecursive($child->id);
        }

        Menu::where('id', $id)->delete();
    }

    /* UPDATE ORDER (DRAG DROP) */
    public function updateOrder(Request $request)
    {
        $tree = $request->input('tree');

        if (!$tree) {
            return response()->json(['error' => 'Tree verisi eksik'], 422);
        }

        $this->updateTree($tree, null);

        return response()->json(['message' => 'Menü sıralaması güncellendi']);
    }

    private function updateTree($items, $parentId)
    {
        foreach ($items as $index => $item) {

            Menu::where('id', $item['id'])->update([
                'parent_id' => $parentId,
                'order' => $index
            ]);

            if (isset($item['children'])) {
                $this->updateTree($item['children'], $item['id']);
            }
        }
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Page;
use App\Services\TranslationService; // Eğer namespace bu şekildeyse import etmek temiz durur

class MenuController extends Controller
{
    // Slug fonksiyonu (Güncellendi: $ignoreId parametresi eklendi)
    private function makeSlug($string, $ignoreId = null)
    {
        // 1. Türkçe karakter dönüşümü
        $turkish = ['ş','Ş','ı','İ','ç','Ç','ü','Ü','ö','Ö','ğ','Ğ'];
        $english = ['s','s','i','i','c','c','u','u','o','o','g','g'];
        $string = str_replace($turkish, $english, $string);

        // 2. Normalize
        $string = strtolower($string);
        $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
        $string = preg_replace('/[\s-]+/', '-', $string);
        $slug = trim($string, '-');

        // 3. Unique yap (Güncellenen kaydın kendisini hariç tut)
        $original = $slug;
        $i = 1;

        while (
            Menu::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    return $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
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

    public function retranslate($id, TranslationService $translator)
    {
        $menu = Menu::findOrFail($id);

        // Güvenli mikro-job tetikleyicisi
        $translator->dispatchTranslationsForMenu($menu->id);

        return response()->json([
            'message' => 'The menu translation process has been restarted in the background.'
        ]);
    }

    /* CREATE */
    public function store(Request $request, TranslationService $translator)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:50',
            'slug'      => 'nullable|string|max:50',
            'page_id'   => 'nullable|exists:pages,id',
            'url'       => 'nullable|url',
            'is_active' => 'boolean'
        ], [
            'title.required' => 'Menu title is required.',
            'title.string'   => 'Menu title must be a string.',
            'title.max'      => 'Menu title may not exceed 50 characters.',
            'page_id.exists' => 'The selected page is invalid.',
            'url.url'        => 'Please enter a valid URL.',
        ]);

        if (empty($validated['slug'])) {
            $validated['slug'] = $this->makeSlug($validated['title']);
        } else {
            $validated['slug'] = $this->makeSlug($validated['slug']);
        }

        // Eğer sayfa seçildiyse URL'i iptal et (Veri tutarlılığı için)
        if (!empty($validated['page_id'])) {
            $validated['url'] = null;
        }

        // Menü oluşturuluyor
        $menu = Menu::create([
            'title'     => $validated['title'],
            'slug'      => $validated['slug'],
            'page_id'   => $validated['page_id'] ?? null,
            'url'       => $validated['url'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
            'order'     => (Menu::max('order') ?? 0) + 1,
        ]);

// Kuyruk erişilemez olursa otomatik senkron fallback çalışsın.
        $translator->dispatchTranslationsForMenu($menu);

        return response()->json([
            'message' => 'Menu created successfully and translated to all languages',
            'menu' => $menu
        ], 201);
    }

    /* UPDATE */
    public function update(Request $request, $id, TranslationService $translator)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'title'     => 'sometimes|required|string|max:50',
            'slug'      => 'nullable|string|max:50',
            'page_id'   => 'nullable|exists:pages,id',
            'url'       => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        // 1. Gelen tüm veriyi modele tek seferde dolduruyoruz (Henüz veritabanına kaydetmez)
        $menu->fill($request->only(['title', 'is_active', 'page_id', 'url']));

        // 2. Slug Mantığı (Eğer request'te slug anahtarı varsa)
        if ($request->has('slug')) {
            $slugSource = $request->filled('slug') ? $validated['slug'] : $menu->title;
            $menu->slug = $this->makeSlug($slugSource, $menu->id);
        } 
        // Alternatif/Bonus: Eğer başlık değiştiyse ve yeni bir slug gönderilmediyse otomatik slug güncellensin mi?
        elseif ($menu->isDirty('title')) {
            $menu->slug = $this->makeSlug($menu->title, $menu->id);
        }

        // 3. Eğer sayfa seçildiyse statik URL'yi sıfırla
        if (!empty($menu->page_id)) { 
            $menu->url = null; 
        }

        // 4. KRİTİK NOKTA: Model veritabanına yazılmadan önce "title" değişti mi kontrol et
        $titleChanged = $menu->isDirty('title');

        $menu->save();

        // 5. Değişiklik varsa kuyruğu tetikle; erişilemezse doğrudan çevir.
        if ($titleChanged) {
            $translator->dispatchTranslationsForMenu($menu);
        }

        return response()->json([
            'message' => 'Menu updated successfully and translations refreshed',
            'menu'    => $menu
        ]);
    }

    /* DELETE */
    public function destroy($id)
    {
        $this->deleteRecursive($id);

        return response()->json([
            'message' => 'Menu and sub-menus deleted successfully'
        ]);
    }

    private function deleteRecursive($id)
    {
        $children = Menu::where('parent_id', $id)->get();

        foreach ($children as $child) {
            $this->deleteRecursive($child->id);
        }

        // Not: Eğer menü silindiğinde çevirilerinin de silinmesini istiyorsan,
        // direkt ham SQL çalıştırmak (Menu::where->delete()) yerine model eventi tetikleyen $menu->delete() metodunu tercih edebilirsin.
        Menu::where('id', $id)->delete();
    }

    /* UPDATE ORDER (DRAG DROP) */
    public function updateOrder(Request $request)
    {
        $tree = $request->input('tree');

        if (!$tree) {
            return response()->json(['error' => 'Tree data is missing'], 422);
        }

        $this->updateTree($tree, null);

        return response()->json(['message' => 'Menu order updated successfully']);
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
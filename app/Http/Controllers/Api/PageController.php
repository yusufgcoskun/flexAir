<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Jobs\TranslatePageJob;
use App\Services\TranslationService;
use Illuminate\Support\Facades\App;

class PageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX — Admin panel liste
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        return Page::select('id', 'title', 'slug', 'template', 'is_active', 'updated_at')
            ->orderBy('title')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW — Frontend: slug ile sayfa getir (EN / varsayılan)
    |--------------------------------------------------------------------------
    */
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        App::setLocale('en');
        view()->share('currentLocale', 'en');
        view()->share('pageForLocale', $page);

        return view('templates.' . $page->template, compact('page'));
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW LOCALIZED — Frontend: /{locale}/{slug}
    |--------------------------------------------------------------------------
    */
    public function showLocalized(string $locale, string $slug)
    {
        // Laravel'in __() ve trans() fonksiyonlarının doğru dili kullanması için KRİTİK
        App::setLocale($locale);

        // Bu locale + slug ile bir çeviri var mı?
        $translation = PageTranslation::where('locale', $locale)
            ->where('slug', $slug)
            ->where('status', 'done')
            ->with('page')
            ->first();

        if (!$translation || !$translation->page || !$translation->page->is_active) {
            abort(404);
        }

        $page = $translation->page;

        // View'a göndereceğimiz "page" nesnesi, çevrilmiş data'yı kullanmalı
        // ama relation/menu gibi şeyler için orijinal $page model davranışı korunmalı.
        // Bu yüzden klonlayıp data/title/slug üzerine yazıyoruz.
        $localizedPage = clone $page;
        $localizedPage->title = $translation->title;
        $localizedPage->slug  = $translation->slug;
        $localizedPage->setRawAttributes(
            array_merge($localizedPage->getAttributes(), [
                'data' => json_encode($translation->data),
            ])
        );
        // cast'in çalışması için data'yı tekrar array'e çevir
        $localizedPage->data = $translation->data;

        view()->share('currentLocale', $locale);
        view()->share('pageForLocale', $localizedPage);
        view()->share('pageTranslation', $translation);
        view()->share('originalPage', $page);

        $page = $localizedPage;

        return view('templates.' . $page->template, compact('page'));
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATE ADHOC — Client-side anlık çeviri (egzotik diller)
    | POST /api/translate-adhoc { slug, locale, language_name }
    |--------------------------------------------------------------------------
    */
    public function translateAdhoc(Request $request, TranslationService $translator)
    {
        $validated = $request->validate([
            'slug'          => 'required|string',
            'locale'        => 'required|string|max:10',
            'language_name' => 'required|string|max:100',
        ]);

        $page = Page::where('slug', $validated['slug'])
            ->where('is_active', true)
            ->firstOrFail();

        try {
            $result = $translator->translateAdHoc($page, $validated['locale'], $validated['language_name']);
        } catch (\Throwable $e) {
            return response()->json(['error' => 'Çeviri başarısız: ' . $e->getMessage()], 500);
        }

        return response()->json([
            'title' => $result['title'] ?? $page->title,
            'data'  => $result['data'] ?? $page->data,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT — Admin panel düzenleme view'ı
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.page-edit', compact('page'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE — Yeni sayfa oluştur
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:100',
            'slug'      => 'required|string|max:100|unique:pages,slug',
            'type'      => 'nullable|in:dynamic,static',
            'template'  => 'required|string|max:50',
            'content'   => 'nullable|string',
            'data'      => 'nullable|array',
            'is_active' => 'boolean',
        ], [
            'title.required'    => 'Sayfa başlığı gereklidir.',
            'slug.required'     => 'Slug gereklidir.',
            'slug.unique'       => 'Bu slug zaten kullanılıyor.',
            'template.required' => 'Şablon seçimi zorunludur.',
        ]);

        $page = Page::create($validated);

        // Yeni sayfa için arka planda çeviri başlat
        TranslatePageJob::dispatch($page->id);

        return response()->json([
            'message' => 'Sayfa başarıyla oluşturuldu.',
            'page'    => $page,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE — Sayfa güncelle
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $validated = $request->validate([
            'title'     => 'sometimes|required|string|max:100',
            'slug'      => 'sometimes|required|string|max:100|unique:pages,slug,' . $id,
            'type'      => 'nullable|in:dynamic,static',
            'template'  => 'sometimes|required|string|max:50',
            'content'   => 'nullable|string',
            'data'      => 'nullable|array',
            'is_active' => 'boolean',
        ], [
            'title.required' => 'Sayfa başlığı gereklidir.',
            'slug.unique'    => 'Bu slug zaten kullanılıyor.',
        ]);

        $page->update($validated);

        // Mevcut çevirileri "stale" işaretle
        PageTranslation::where('page_id', $page->id)->update(['status' => 'stale']);

        // Job'ı kuyruğa ekle (QUEUE_CONNECTION=sync ise anında çalışır)
        TranslatePageJob::dispatch($page->id);

        return response()->json([
            'message' => 'Sayfa başarıyla güncellendi.',
            'page'    => $page->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY — Sayfa sil
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);

        // Menüde bağlı sayfa varsa uyar
        if ($page->menus()->exists()) {
            return response()->json([
                'message' => 'Bu sayfa menülerde kullanılıyor. Önce menü bağlantısını kaldırın.',
            ], 422);
        }

        $page->delete();

        return response()->json(['message' => 'Sayfa başarıyla silindi.']);
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE ACTIVE — Aktif/Pasif geçiş
    |--------------------------------------------------------------------------
    */
    public function toggleActive($id)
    {
        $page = Page::findOrFail($id);
        $page->update(['is_active' => !$page->is_active]);

        return response()->json([
            'message'   => 'Sayfa durumu güncellendi.',
            'is_active' => $page->is_active,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATIONS STATUS — Admin panelde çeviri durumunu görmek için
    |--------------------------------------------------------------------------
    */
    public function translationsStatus($id)
    {
        $page = Page::findOrFail($id);

        $translations = $page->translations()
            ->get(['locale', 'slug', 'status', 'translated_at']);

        return response()->json([
            'page_id'      => $page->id,
            'translations' => $translations,
            'available_locales' => array_keys(TranslationService::SERVER_LOCALES),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RETRANSLATE — Manuel olarak yeniden çeviri tetikle
    |--------------------------------------------------------------------------
    */
    public function retranslate($id)
    {
        $page = Page::findOrFail($id);

        TranslatePageJob::dispatch($page->id);
        PageTranslation::where('page_id', $page->id)->update(['status' => 'stale']);

        return response()->json(['message' => 'Çeviri işlemi arka planda başlatıldı.']);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATE ALL — Tüm sayfaları tek seferde çevir
    | POST /api/pages/translate-all
    | QUEUE_CONNECTION=sync olduğu için direkt çalışır, worker gerekmez.
    | Not: Sayfa sayısına göre 2-5 dakika sürebilir, timeout'a dikkat.
    |--------------------------------------------------------------------------
    */
    public function translateAll(TranslationService $translator)
    {
        set_time_limit(600);

        $pages   = Page::where('is_active', true)->get();
        $results = [];

        foreach ($pages as $page) {
            try {
                $translator->translatePageToAllLocales($page);
                $results[$page->slug] = '✅ tüm diller tek istekte çevrildi';
            } catch (\Throwable $e) {
                $results[$page->slug] = '❌ ' . $e->getMessage();
            }

            // Sayfalar arası kısa bekleme
            sleep(3);
        }

        return response()->json([
            'message' => count($pages) . ' sayfa çevrildi.',
            'results' => $results,
        ]);
    }
}
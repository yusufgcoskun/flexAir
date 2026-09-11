<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Services\TranslationService;
use Illuminate\Support\Facades\App;

class PageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX — Admin panel liste
    |--------------------------------------------------------------------------
    |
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
    |
    */
    public function show($slug)
{
    $page = Page::where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

    $previewKey = 'page_preview_' . $page->id;
    if (session()->has($previewKey)) {
        $preview = session($previewKey);
        $page->title = $preview['title'] ?? $page->title;
        $page->data  = $preview['data']  ?? $page->data;
    }

    App::setLocale('en');
    view()->share('currentLocale', 'en');
    view()->share('pageForLocale', $page);
    view()->share('isPreviewMode', request()->has('preview_lang'));

    return view('templates.' . $page->template, compact('page'));
}

    /*
    |--------------------------------------------------------------------------
    | SHOW LOCALIZED — Frontend: /{locale}/{slug}
    |--------------------------------------------------------------------------
    |
    */
    public function showLocalized(string $locale, string $slug)
    {
        App::setLocale($locale);

        // Önce bu slug'a ait HERHANGİ bir çeviri kaydı var mı bak (page_id bulmak için)
        $translation = PageTranslation::where('locale', $locale)
            ->where('slug', $slug)
            ->with('page')
            ->first();

        if (!$translation) {

            /*
            * Translation kaydı henüz oluşturulmamış olabilir.
            *
            * Örneğin yeni oluşturulan sayfada job henüz çalışmadıysa
            * /tr/... URL'si için page_translations kaydı bulunmayabilir.
            *
            * Bu durumda slug'ın İngilizce/orijinal Page slug'ı olduğunu
            * varsayarak orijinal sayfayı bulmaya çalışıyoruz.
            */
            $originalPage = Page::where('slug', $slug)
                ->where('is_active', true)
                ->first();

            if (!$originalPage) {
                abort(404);
            }

            view()->share('currentLocale', $locale);
            view()->share('pageForLocale', $originalPage);
            view()->share('originalPage', $originalPage);
            view()->share('isUntranslated', true);
            view()->share(
                'untranslatedLangName',
                TranslationService::SERVER_LOCALES[$locale] ?? $locale
            );

            return view(
                'templates.' . $originalPage->template,
                ['page' => $originalPage]
            );
        }

        if (!$translation->page || !$translation->page->is_active) {
            abort(404);
        }

        $page = $translation->page;

        // ✅ Çeviri TAM olarak bitmiş — normal localized render
        if ($translation->status === 'done') {
            $localizedPage = clone $page;
            $localizedPage->title = $translation->title;
            $localizedPage->slug  = $translation->slug;
            $localizedPage->setRawAttributes(
                array_merge($localizedPage->getAttributes(), [
                    'data' => json_encode($translation->data),
                ])
            );
            $localizedPage->data = $translation->data;

            view()->share('currentLocale', $locale);
            view()->share('pageForLocale', $localizedPage);
            view()->share('pageTranslation', $translation);
            view()->share('originalPage', $page);
            view()->share('isUntranslated', false);

            return view('templates.' . $localizedPage->template, ['page' => $localizedPage]);
        }

        // 🔄 Çeviri henüz bitmemiş / başarısız (processing, failed, stale)
        // → ORİJİNAL sayfayı göster, banner ile uyar
        view()->share('currentLocale', $locale);
        view()->share('pageForLocale', $page);
        view()->share('isUntranslated', true);
        view()->share('untranslatedLangName', TranslationService::SERVER_LOCALES[$locale] ?? $locale);

        return view('templates.' . $page->template, ['page' => $page]);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATE ADHOC — Client-side anlık çeviri (egzotik diller)
    |--------------------------------------------------------------------------
    |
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
    |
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
    |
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
            'title.required'    => 'A page title is required.',
            'slug.required'     => 'A slug is required.',
            'slug.unique'       => 'This slug is already in use.',
            'template.required' => 'A template selection is required.',
        ]);

        // Sayfa oluşturulduğu an Page modelindeki booted() metodu değişikliği sezip
        // arka planda 15 dilin mikro-job'larını otomatik olarak fırlatacaktır.
        $page = Page::create($validated);

        return response()->json([
            'message' => 'The page was successfully generated and added to the translation queue.',
            'page'    => $page,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE — Sayfa güncelle
    |--------------------------------------------------------------------------
    |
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
            'title.required' => 'A page title is required.',
            'slug.unique'    => 'This slug is already in use.',
        ]);

        // Eski çevirileri güncel değil (stale) olarak işaretliyoruz
        PageTranslation::where('page_id', $page->id)->update(['status' => 'stale']);

        // Güncelleme yapıldığı an Page modelindeki booted() metodu title, data veya content'in
        // değişip değişmediğini kontrol edecek, değiştiyse yeni kuyrukları dolduracaktır.
        $page->update($validated);

        return response()->json([
            'message' => 'The page has been successfully updated, and translations are refreshing in the background.',
            'page'    => $page->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY — Sayfa sil
    |--------------------------------------------------------------------------
    |
    */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);

        if ($page->menus()->exists()) {
            return response()->json([
                'message' => 'This page is being used in menus. Please remove the menu link first.',
            ], 422);
        }

        $page->delete();

        return response()->json(['message' => 'The page has been successfully deleted.']);
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE ACTIVE — Aktif/Pasif geçiş
    |--------------------------------------------------------------------------
    |
    */
    public function toggleActive($id)
    {
        $page = Page::findOrFail($id);
        
        // Sadece durum değiştiği ve title/data/content ellenmediği için 
        // modelimiz bunu sezip boş yere Groq API'sine kuyruk fırlatmayacaktır.
        $page->update(['is_active' => !$page->is_active]);

        return response()->json([
            'message'   => 'The page status has been updated.',
            'is_active' => $page->is_active,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATIONS STATUS — Admin panelde çeviri durumunu görmek için
    |--------------------------------------------------------------------------
    |
    */
    public function translationsStatus($id)
    {
        $page = Page::findOrFail($id);

        $translations = $page->translations()
            ->get(['locale', 'slug', 'status', 'translated_at']);

        return response()->json([
            'page_id'           => $page->id,
            'translations'      => $translations,
            'available_locales' => array_keys(TranslationService::SERVER_LOCALES),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | RETRANSLATE — Manuel olarak yeniden çeviri tetikle
    |--------------------------------------------------------------------------
    |
    */
    public function retranslate($id, TranslationService $translator)
    {
        $page = Page::findOrFail($id);

        PageTranslation::where('page_id', $page->id)->update(['status' => 'stale']);

        // Hata veren eski tekil job yapısı yerine yeni mikro-job fırlatıcı servis metodumuzu çağırıyoruz
        $translator->dispatchTranslationsForPage($page->id);

        return response()->json(['message' => 'The translation process has been restarted in the background.']);
    }

    /*
    |--------------------------------------------------------------------------
    | TRANSLATE ALL — Tüm sayfaları tek seferde kuyruğa ekle
    |--------------------------------------------------------------------------
    |
    */
    public function translateAll(TranslationService $translator)
    {
        $pages = Page::where('is_active', true)->get();
        $results = [];
        $pageOffset = 0;
        $localeCount = count(TranslationService::SERVER_LOCALES) - 1; // default hariç

        foreach ($pages as $page) {
            try {
                PageTranslation::where('page_id', $page->id)->update(['status' => 'stale']);
                $translator->dispatchTranslationsForPage($page->id, $pageOffset);
                $results[$page->slug] = '✅ Translation tasks in 15 languages have been successfully added to the queue.';
            } catch (\Throwable $e) {
                $results[$page->slug] = '❌ Error: ' . $e->getMessage();
            }
            $pageOffset += $localeCount * 25; // bir sonraki sayfa öncekinin tüm dilleri bitene kadar başlamasın
        }

        return response()->json([
            'message' => count($pages) . ' pages have been added to the translation queue.',
            'results' => $results,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | PREVIEW — Geçici önizleme (kayıt yapmaz)
    |--------------------------------------------------------------------------
    */
    public function preview(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        session(['page_preview_' . $id => [
            'title' => $request->input('title'),
            'data'  => $request->input('data'),
        ]]);

        return response()->json(['ok' => true]);
    }

    /*
    |--------------------------------------------------------------------------
    | CLEAR PREVIEW — Preview session'ını temizle
    |--------------------------------------------------------------------------
    */
    public function clearPreview($id)
    {
        session()->forget('page_preview_' . $id);
        return response()->json(['ok' => true]);
    }
}
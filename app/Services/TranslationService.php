<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Jobs\TranslateMenuJob;
use App\Models\Menu;
use App\Models\MenuTranslation;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Jobs\TranslateCategoryJob;
use App\Models\Category;
use App\Models\CategoryTranslation;

class TranslationService
{
    public const SERVER_LOCALES = [
        'tr' => 'Turkish',
        'de' => 'German',
        'fr' => 'French',
        'es' => 'Spanish',
        'ar' => 'Arabic',
        'zh' => 'Chinese',
        'ja' => 'Japanese',
        'ko' => 'Korean',
        'ru' => 'Russian',
        'pt' => 'Portuguese',
        'it' => 'Italian',
        'nl' => 'Dutch',
        'hi' => 'Hindi',
        'id' => 'Indonesian',
        'pl' => 'Polish',
    ];

    private string $apiKey;
    private string $url;

    public function __construct()
    {
        $this->apiKey = config('services.groq.api_key');
        $this->url = config('services.groq.api_url');
    }

    public function markPermanentlyFailed(int $pageId, string $locale): void
    {
        DB::table('page_translations')
            ->where('page_id', $pageId)
            ->where('locale', $locale)
            ->update([
                'status' => 'failed',
                'updated_at' => now(),
            ]);
    }

    public function dispatchTranslationsForPage($pageId, int $baseDelay = 0): void
    {
        $defaultLocale = config('app.locale', 'en');
        $delay = $baseDelay;

        $page = \App\Models\Page::find($pageId);

        if (!$page) {
            return;
        }

        foreach (self::SERVER_LOCALES as $locale => $langName) {

            if ($locale === $defaultLocale) {
                continue;
            }

            /*
            * Job başlamadan önce translation kaydını oluştur.
            * Böylece /tr/slug gibi URL'ler job çalışmasını beklemeden
            * mevcut olur ve Controller orijinal sayfayı gösterebilir.
            */
            $exists = DB::table('page_translations')
                ->where('page_id', $page->id)
                ->where('locale', $locale)
                ->exists();

            if (!$exists) {

                $fallbackData = is_array($page->data)
                    ? json_encode($page->data, JSON_UNESCAPED_UNICODE)
                    : $page->data;

                $initialSlug = Str::slug($page->title);

                DB::table('page_translations')->insert([
                    'page_id' => $page->id,
                    'locale' => $locale,
                    'slug' => $initialSlug,
                    'title' => $page->title,
                    'data' => $fallbackData,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            } else {

                /*
                * Var olan kayıt stale/failed durumundaysa
                * yeni çeviri işlemi başlamadan pending yap.
                */
                DB::table('page_translations')
                    ->where('page_id', $page->id)
                    ->where('locale', $locale)
                    ->update([
                        'status' => 'pending',
                        'updated_at' => now(),
                    ]);
            }

            \App\Jobs\TranslatePageJob::dispatch(
                $pageId,
                $locale,
                $langName
            )->delay(now()->addSeconds($delay));

            $delay += 25;
        }
    }

    public function dispatchTranslationsForMenu(int $menuId, int $baseDelay = 0): void
    {
        if (!Menu::whereKey($menuId)->exists()) {
            return;
        }

        $defaultLocale = config('app.locale', 'en');
        $delay = $baseDelay;

        foreach (self::SERVER_LOCALES as $locale => $langName) {
            if ($locale === $defaultLocale) {
                continue;
            }

            TranslateMenuJob::dispatch($menuId, $locale, $langName)
                ->delay(now()->addSeconds($delay));

            $delay += 25;
        }
    }

    public function translateMenuToLocale(Menu $menu, string $locale, string $langName): array
    {
        $sourceTitle = $menu->getRawOriginal('title');
        $prompt = "You are a professional website translator. Translate the following JSON object's title into language code: '{$locale}' ({$langName}). Keep the key exactly the same. Return ONLY the translated JSON object.\n\n"
            . json_encode(['title' => $sourceTitle], JSON_UNESCAPED_UNICODE);

        $translatedData = $this->callGroq($prompt);
        $translatedTitle = $translatedData['title'] ?? null;

        if (!is_string($translatedTitle) || trim($translatedTitle) === '') {
            throw new \UnexpectedValueException("Menu title translation was empty for locale '{$locale}'.");
        }

        MenuTranslation::updateOrCreate(
            ['menu_id' => $menu->id, 'locale' => $locale],
            ['title' => $translatedTitle]
        );

        return ['title' => $translatedTitle];
    }

    public function translatePageToLocale($page, string $locale, string $langName): array
    {
        // 0. Sadece hiç kayıt yoksa placeholder oluştur (mevcut iyi çeviriyi asla silme)
        $exists = DB::table('page_translations')
            ->where('page_id', $page->id)
            ->where('locale', $locale)
            ->exists();

        if (!$exists) {
            $fallbackData = is_array($page->data) ? json_encode($page->data, JSON_UNESCAPED_UNICODE) : $page->data;
            $initialSlug = Str::slug($page->title);

            DB::table('page_translations')->insert([
                'page_id'    => $page->id,
                'locale'     => $locale,
                'slug'       => $initialSlug,
                'title'      => $page->title,
                'data'       => $fallbackData,
                'status'     => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 1. BAŞLIĞI ÇEVİR
        $titlePayload = ['title' => $page->title];
        $titlePrompt = "You are a professional website translator. Translate the following JSON object's title into language code: '{$locale}' ({$langName}). Keep the key exactly the same. Return ONLY the translated JSON object.\n\n" . json_encode($titlePayload, JSON_UNESCAPED_UNICODE);
        
        $translatedTitleData = $this->callGroq($titlePrompt);
        $translatedTitle = $translatedTitleData['title'] ?? $page->title;

        // 2. DATA / CONTENT İÇERİĞİNİ HAZIRLA
        $sourceArray = [];
        if (!empty($page->data)) {
            $sourceArray = is_string($page->data) ? json_decode($page->data, true) : $page->data;
            if (!is_array($sourceArray)) {
                $sourceArray = ['content' => $page->data];
            }
        } elseif (!empty($page->content)) {
            $sourceArray = ['content' => $page->content];
        }

        // 3. SADECE METİNLERİ AYIKLA
        $flatStrings = $this->getTranslatablePaths($sourceArray);
        $savedData = null;

        if (!empty($flatStrings)) {
            $numericPayload = [];
            $idToPathMap = [];
            $index = 0;

            foreach ($flatStrings as $path => $value) {
                $stringIndex = (string)$index;
                $numericPayload[$stringIndex] = $value;
                $idToPathMap[$stringIndex] = $path;
                $index++;
            }

            $chunks = $this->chunkByLength($numericPayload, 2000);
            $translatedFlat = [];

            foreach ($chunks as $chunk) {
                $chunkResult = $this->translateChunkWithFallback($chunk, $locale, $langName);
                if (is_array($chunkResult)) {
                    $translatedFlat = $translatedFlat + $chunkResult;
                }
                usleep(400000);
            }

            // 4. MASKELENMİŞ VERİYİ ORİJİNAL İSKELETE GERİ YERLEŞTİR
            $rebuiltArray = $sourceArray;
            foreach ($translatedFlat as $id => $value) {
                if (isset($idToPathMap[$id])) {
                    $path = $idToPathMap[$id];
                    data_set($rebuiltArray, $path, $value);
                }
            }
            $savedData = json_encode($rebuiltArray, JSON_UNESCAPED_UNICODE);
        } else {
            $savedData = json_encode($sourceArray, JSON_UNESCAPED_UNICODE);
        }

        // 5. SLUG VE UNIQUE KORUMASI
        $slug = Str::slug($translatedTitle);
        if (empty($slug)) {
            $slug = Str::slug($page->title) . '-' . $locale;
        }

        $originalSlug = $slug;
        $counter = 1;
        while (DB::table('page_translations')
            ->where('locale', $locale)
            ->where('slug', $slug)
            ->where('page_id', '!=', $page->id)
            ->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // 6. ÇEVİRİ BAŞARIYLA BİTTİ -> STATUS 'done' YAPILIYOR
        DB::table('page_translations')->updateOrInsert(
            ['page_id' => $page->id, 'locale' => $locale],
            [
                'slug'          => $slug,
                'title'         => $translatedTitle,
                'data'          => $savedData,
                'status'        => 'done', // Artık tamamlandı!
                'translated_at' => now(),
                'updated_at'    => now(),
            ]
        );

        return ['title' => $translatedTitle, 'data' => $savedData];
    }

    private function translateChunkWithFallback(array $chunk, string $locale, string $langName, int $depth = 0): array
    {
        if (empty($chunk)) return [];

        try {
            $dataPrompt = "You are a professional website translator. Translate the text values of this JSON object into language: '{$locale}' ({$langName}). The keys are simple numeric IDs, do NOT change, modify, or translate the keys. Translate ONLY the text values. Return ONLY the translated JSON object.\n\n"
                . json_encode($chunk, JSON_UNESCAPED_UNICODE | JSON_FORCE_OBJECT);

            return $this->callGroq($dataPrompt);
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'Groq API sürekli meşgul') || str_contains($e->getMessage(), 'limit aşımı')) {
                throw $e;
            }

            if (count($chunk) > 1 && $depth < 4) {
                $halfSize = (int)ceil(count($chunk) / 2);
                $parts = array_chunk($chunk, $halfSize, true);
                
                $mergedResult = [];
                foreach ($parts as $part) {
                    $mergedResult = $mergedResult + $this->translateChunkWithFallback($part, $locale, $langName, $depth + 1);
                }
                return $mergedResult;
            }

            Log::warning("Çeviri parçası başarısız oldu, orijinali korundu", [
                'locale' => $locale,
                'error'  => $e->getMessage(),
            ]);
            
            throw $e;
        }
    }

    private function getTranslatablePaths(array $array, string $prefix = ''): array
    {
        $excludedKeys = ['type', 'enabled', 'icon', 'dark', 'image', 'photo', 'btn_url', 'btn1_url', 'btn2_url'];

        $paths = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $paths = array_merge($paths, $this->getTranslatablePaths($value, $prefix . $key . '.'));
            } elseif (is_string($value) && trim($value) !== '') {
                $trimmed = trim($value);

                if (in_array($key, $excludedKeys, true)) continue;

                if (is_numeric($trimmed)) continue;
                if (str_starts_with($trimmed, 'http://') || str_starts_with($trimmed, 'https://')) continue;
                if (preg_match('/\.(jpg|jpeg|png|gif|webp|svg|ico|pdf|mp4)$/i', $trimmed)) continue;
                if (preg_match('/^#[a-fA-F0-9]{3,6}$/', $trimmed)) continue;
                if (strlen(preg_replace('/[^a-zA-Z0-9çğıöşüÇĞİÖŞÜ]/u', '', $trimmed)) === 0) continue;
                if ($prefix . $key === 'og.image') continue;

                $paths[$prefix . $key] = $value;
            }
        }
        return $paths;
    }

    private function chunkByLength(array $numericPayload, int $maxCharsPerChunk = 2000): array
    {
        $chunks = [];
        $current = [];
        $currentLength = 0;

        foreach ($numericPayload as $key => $value) {
            $len = mb_strlen($value);
            if ($currentLength + $len > $maxCharsPerChunk && !empty($current)) {
                $chunks[] = $current;
                $current = [];
                $currentLength = 0;
            }
            $current[$key] = $value;
            $currentLength += $len;
        }
        if (!empty($current)) $chunks[] = $current;

        return $chunks;
    }

    private function callGroq(string $prompt, int $attempt = 1): array
    {
        $response = Http::timeout(60)
            ->withoutVerifying() 
            ->withToken($this->apiKey)
            ->post($this->url, [
                'model' => 'openai/gpt-oss-20b',
                'reasoning_effort' => 'low',
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.1,
                'response_format' => ['type' => 'json_object']
            ]);

        if ($response->status() === 429 || $response->status() === 500 || $response->status() === 503 || str_contains($response->body(), 'over capacity')) {
            if ($attempt >= 4) {
                throw new \Exception('Groq API sürekli meşgul veya limit aşımı: ' . $response->body());
            }
            
            $sleepTime = $attempt * 15; 
            sleep($sleepTime); 
            
            return $this->callGroq($prompt, $attempt + 1);
        }

        if (!$response->successful()) {
            throw new \Exception('Groq API Hatası: ' . $response->body());
        }

        $result = $response->json();
        $text = $result['choices'][0]['message']['content'] ?? '{}';

        return json_decode(trim($text), true) ?? [];
    }

     public function dispatchTranslationsForProduct(int $productId, int $baseDelay = 0): void
    {
        $product = Product::find($productId);
        if (!$product) {
            return;
        }

        $defaultLocale = config('app.locale', 'en');
        $delay = $baseDelay;

        foreach (self::SERVER_LOCALES as $locale => $langName) {
            if ($locale === $defaultLocale) {
                continue;
            }

            $exists = DB::table('product_translations')
                ->where('product_id', $product->id)
                ->where('locale', $locale)
                ->exists();

            if (!$exists) {
                $initialSlug = $this->uniqueProductTranslationSlug(
                    Str::slug($product->name) ?: ($product->slug . '-' . $locale),
                    $locale,
                    $product->id
                );

                ProductTranslation::create([
                    'product_id'        => $product->id,
                    'locale'            => $locale,
                    'slug'              => $initialSlug,
                    'name'              => $product->name,
                    'short_description' => $product->short_description,
                    'description'       => $product->description,
                    'specifications'    => $product->specifications,
                    'meta_title'        => $product->meta_title,
                    'meta_description'  => $product->meta_description,
                    'status'            => 'pending',
                ]);
            } else {
                DB::table('product_translations')
                    ->where('product_id', $product->id)
                    ->where('locale', $locale)
                    ->update(['status' => 'pending', 'updated_at' => now()]);
            }

            \App\Jobs\TranslateProductJob::dispatch($product->id, $locale, $langName)
                ->delay(now()->addSeconds($delay));

            $delay += 25;
        }
    }

    public function translateProductToLocale(Product $product, string $locale, string $langName): array
    {
        // Prepare specifications as [{label, value}] so both keys and values translate cleanly
        $specPairs = [];
        if (is_array($product->specifications)) {
            foreach ($product->specifications as $k => $v) {
                $specPairs[] = ['label' => (string) $k, 'value' => (string) $v];
            }
        }

        $payload = [
            'name'              => $product->getRawOriginal('name'),
            'short_description' => $product->getRawOriginal('short_description'),
            'description'       => $product->getRawOriginal('description'),
            'meta_title'        => $product->getRawOriginal('meta_title'),
            'meta_description'  => $product->getRawOriginal('meta_description'),
            'specifications'    => $specPairs,
        ];

        $prompt = "You are a professional e-commerce translator. Translate the text values in the following JSON object into language code '{$locale}' ({$langName}). "
            . "Keep all JSON keys ('name', 'short_description', 'description', 'meta_title', 'meta_description', 'specifications', 'label', 'value') EXACTLY the same. "
            . "Preserve null values as null, and keep technical units/model numbers intact. Return ONLY the valid JSON object.\n\n"
            . json_encode($payload, JSON_UNESCAPED_UNICODE);

        $translated = $this->callGroq($prompt);

        $translatedName = !empty($translated['name']) ? $translated['name'] : $product->name;

        $translatedSpecs = null;
        if (!empty($specPairs)) {
            $translatedSpecs = [];
            $returnedSpecs = $translated['specifications'] ?? [];
            foreach ($specPairs as $i => $pair) {
                $label = $returnedSpecs[$i]['label'] ?? $pair['label'];
                $val   = $returnedSpecs[$i]['value'] ?? $pair['value'];
                $translatedSpecs[$label] = $val;
            }
        }

        $baseSlug = Str::slug($translatedName) ?: ($product->slug . '-' . $locale);
        $slug = $this->uniqueProductTranslationSlug($baseSlug, $locale, $product->id);

        ProductTranslation::updateOrCreate(
            ['product_id' => $product->id, 'locale' => $locale],
            [
                'slug'              => $slug,
                'name'              => $translatedName,
                'short_description' => array_key_exists('short_description', $translated) ? $translated['short_description'] : $product->short_description,
                'description'       => array_key_exists('description', $translated) ? $translated['description'] : $product->description,
                'meta_title'        => array_key_exists('meta_title', $translated) ? $translated['meta_title'] : $product->meta_title,
                'meta_description'  => array_key_exists('meta_description', $translated) ? $translated['meta_description'] : $product->meta_description,
                'specifications'    => $translatedSpecs,
                'status'            => 'done',
                'translated_at'     => now(),
            ]
        );

        return ['name' => $translatedName, 'slug' => $slug];
    }

    private function uniqueProductTranslationSlug(string $baseSlug, string $locale, int $productId): string
    {
        $slug = $baseSlug;
        $counter = 1;

        while (DB::table('product_translations')
            ->where('locale', $locale)
            ->where('slug', $slug)
            ->where('product_id', '!=', $productId)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }

    public function dispatchTranslationsForCategory(int $categoryId, int $baseDelay = 0): void
    {
        $category = Category::find($categoryId);
        if (!$category) {
            return;
        }

        $defaultLocale = config('app.locale', 'en');
        $delay = $baseDelay;

        foreach (self::SERVER_LOCALES as $locale => $langName) {
            if ($locale === $defaultLocale) {
                continue;
            }

            $initialSlug = $this->uniqueCategoryTranslationSlug(
                Str::slug($category->name) ?: ($category->slug . '-' . $locale),
                $locale,
                $category->id
            );

            $existing = CategoryTranslation::withTrashed()
                ->where('category_id', $category->id)
                ->where('locale', $locale)
                ->first();

            if (!$existing) {
                CategoryTranslation::create([
                    'category_id'      => $category->id,
                    'locale'           => $locale,
                    'slug'             => $initialSlug,
                    'name'             => $category->name,
                    'description'      => $category->description,
                    'meta_title'       => $category->meta_title,
                    'meta_description' => $category->meta_description,
                    'status'           => 'pending',
                ]);
            } else {
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update(['status' => 'pending']);
            }

            TranslateCategoryJob::dispatch($category->id, $locale, $langName)
                ->delay(now()->addSeconds($delay));

            $delay += 25;
        }
    }

    public function translateCategoryToLocale(Category $category, string $locale, string $langName): array
    {
        $payload = [
            'name'             => $category->getRawOriginal('name'),
            'description'      => $category->getRawOriginal('description'),
            'meta_title'       => $category->getRawOriginal('meta_title'),
            'meta_description' => $category->getRawOriginal('meta_description'),
        ];

        $prompt = "You are a professional e-commerce translator. Translate the text values in the following JSON object into language code '{$locale}' ({$langName}). "
            . "Keep all JSON keys ('name', 'description', 'meta_title', 'meta_description') EXACTLY the same. "
            . "Preserve null values as null. Return ONLY the valid JSON object.\n\n"
            . json_encode($payload, JSON_UNESCAPED_UNICODE);

        $translated = $this->callGroq($prompt);
        $translatedName = !empty($translated['name']) ? $translated['name'] : $category->name;

        $baseSlug = Str::slug($translatedName) ?: ($category->slug . '-' . $locale);
        $slug = $this->uniqueCategoryTranslationSlug($baseSlug, $locale, $category->id);

        CategoryTranslation::withTrashed()->updateOrCreate(
            ['category_id' => $category->id, 'locale' => $locale],
            [
                'slug'             => $slug,
                'name'             => $translatedName,
                'description'      => array_key_exists('description', $translated) ? $translated['description'] : $category->description,
                'meta_title'       => array_key_exists('meta_title', $translated) ? $translated['meta_title'] : $category->meta_title,
                'meta_description' => array_key_exists('meta_description', $translated) ? $translated['meta_description'] : $category->meta_description,
                'status'           => 'done',
                'translated_at'    => now(),
                'deleted_at'       => null,
            ]
        );

        return ['name' => $translatedName, 'slug' => $slug];
    }

    private function uniqueCategoryTranslationSlug(string $baseSlug, string $locale, int $categoryId): string
    {
        $slug = $baseSlug;
        $counter = 1;

        while (DB::table('category_translations')
            ->where('locale', $locale)
            ->where('slug', $slug)
            ->where('category_id', '!=', $categoryId)
            ->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        return $slug;
    }
}
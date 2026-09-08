<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

    public function dispatchTranslationsForPage($pageId): void
    {
        $defaultLocale = config('app.locale', 'en');

        foreach (self::SERVER_LOCALES as $locale => $langName) {
            // Kaynak dili çevirmeye gerek yok
            if ($locale === $defaultLocale) {
                continue;
            }

            // Her dil için kuyruğa bağımsız birer iş bırakıyoruz
            \App\Jobs\TranslatePageJob::dispatch($pageId, $locale, $langName);
        }
    }

    public function translatePageToLocale($page, string $locale, string $langName): array
    {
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

        // 3. SADECE METİNLERİ AYIKLA (Filtreli)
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

            // Temel paket boyutunu garanti olsun diye 15 yapıyoruz
            $chunks = array_chunk($numericPayload, 15, true);
            $translatedFlat = [];

            foreach ($chunks as $chunk) {
                // Kendi kendini iyileştiren recursive çeviri fonksiyonunu çağırıyoruz
                $chunkResult = $this->translateChunkWithFallback($chunk, $locale, $langName);
                if (is_array($chunkResult)) {
                    $translatedFlat = $translatedFlat + $chunkResult;
                }
                usleep(400000); // 0.4 saniye soluklan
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

        // 6. VERİTABANINA KAYDET
        DB::table('page_translations')->updateOrInsert(
            ['page_id' => $page->id, 'locale' => $locale],
            [
                'slug' => $slug,
                'title' => $translatedTitle,
                'data' => $savedData,
                'status' => 'done',
                'translated_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        sleep(1);

        return ['title' => $translatedTitle, 'data' => $savedData];
    }

    /**
     * SİHİRLİ KISIM: Eğer Groq bir pakette patlarsa, paketi otomatik ikiye bölüp tekrar dener!
     */
    private function translateChunkWithFallback(array $chunk, string $locale, string $langName, int $depth = 0): array
    {
        if (empty($chunk)) return [];

        try {
            $dataPrompt = "You are a professional website translator. Translate the text values of this JSON object into language: '{$locale}' ({$langName}). The keys are simple numeric IDs, do NOT change, modify, or translate the keys. Translate ONLY the text values. Return ONLY the translated JSON object.\n\n" . json_encode($chunk, JSON_UNESCAPED_UNICODE);

            return $this->callGroq($dataPrompt);
        } catch (\Exception $e) {

            // 🛑 KRİTİK MÜDAHALE: Eğer hata hız limitinden (429) kaynaklanıyorsa hatayı YUTMA!
            // Direkt yukarı fırlat ki Job başarısız olsun ve Laravel bunu ileri bir tarihe ertelesin.
            if (str_contains($e->getMessage(), 'Groq API sürekli meşgul') || str_contains($e->getMessage(), 'limit aşımı')) {
                throw $e;
            }

            // Eğer hata sadece JSON formatı veya veri büyüklüğü kaynaklıysa (Orijinal mantığın) parçala
            if (count($chunk) > 1 && $depth < 4) {
                $halfSize = (int)ceil(count($chunk) / 2);
                $parts = array_chunk($chunk, $halfSize, true);

                $mergedResult = [];
                foreach ($parts as $part) {
                    $mergedResult = $mergedResult + $this->translateChunkWithFallback($part, $locale, $langName, $depth + 1);
                }
                return $mergedResult;
            }

            return $chunk;
        }
    }

    /**
     * Akıllı filtreleyici (Görselleri, linkleri ve hex kodlarını eler)
     */
    private function getTranslatablePaths(array $array, string $prefix = ''): array
    {
        $excludedKeys = ['type', 'enabled', 'icon', 'dark', 'image', 'photo', 'btn_url', 'btn1_url', 'btn2_url'];

        $paths = [];
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $paths = array_merge($paths, $this->getTranslatablePaths($value, $prefix . $key . '.'));
            } elseif (is_string($value) && trim($value) !== '') {
                $trimmed = trim($value);

                if (in_array($key, $excludedKeys, true)) continue; // 👈 asıl fix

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

    /**
     * BONUS: Menü çevirisi
    */

    public function dispatchTranslationsForMenu($menuId): void
    {
        $menu = \App\Models\Menu::find($menuId);
        if (!$menu) return;

        $defaultLocale = config('app.locale', 'en');
        $targetLocales = [];

        foreach (self::SERVER_LOCALES as $locale => $langName) {
            if ($locale === $defaultLocale) continue;
            $targetLocales[$locale] = $langName;
        }

        // Tüm dillere tek bir prompt ile çeviri isteği atıyoruz
        $payload = ['title' => $menu->title];
        $localesJson = json_encode($targetLocales, JSON_UNESCAPED_UNICODE);
        
        $prompt = "You are a professional website translator. Translate the following JSON object's title into multiple languages specified in this target map: {$localesJson}.\n" .
                  "Return a JSON object where keys are the language codes (e.g., 'de', 'fr', 'es') and values are the translated titles as objects or direct strings mapped to the original keys.\n" .
                  "Format requirement: Return ONLY a valid JSON object matching the target languages structure.\n\n" . 
                  json_encode($payload, JSON_UNESCAPED_UNICODE);

        try {
            $translatedResults = $this->callGroq($prompt);

            foreach ($targetLocales as $locale => $langName) {
                $translatedTitle = $translatedResults[$locale]['title'] ?? $translatedResults[$locale] ?? $menu->title;

                \Illuminate\Support\Facades\DB::table('menu_translations')->updateOrInsert(
                    ['menu_id' => $menu->id, 'locale' => $locale],
                    [
                        'title'      => $translatedTitle,
                        'url'        => $menu->type === 'static' ? $menu->url : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Toplu Menü Çeviri Hatası: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Tek bir menü elemanını hedef dile çevirir ve veritabanına yazar.
     */
    public function translateMenuToLocale($menu, string $locale, string $langName): array
    {
        $titlePayload = ['title' => $menu->title];
        $titlePrompt = "You are a professional website translator. Translate the following JSON object's title into language code: '{$locale}' ({$langName}). Keep the key exactly the same. Return ONLY the translated JSON object.\n\n" . json_encode($titlePayload, JSON_UNESCAPED_UNICODE);

        // Zırhlı callGroq metodunu çağırıyoruz
        $translatedData = $this->callGroq($titlePrompt);
        $translatedTitle = $translatedData['title'] ?? $menu->title;

        // Veritabanına kaydet
        \Illuminate\Support\Facades\DB::table('menu_translations')->updateOrInsert(
            ['menu_id' => $menu->id, 'locale' => $locale],
            [
                'title'      => $translatedTitle,
                'url'        => $menu->type === 'static' ? $menu->url : null,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        return ['title' => $translatedTitle];
    }

    /**
     * BONUS: Blade dosyalarındaki hardcoded veriler için global JSON çevirici!
     * resources/lang/tr.json dosyasını okur, diğer tüm dillere otomatik çevirip kaydeder.
     */
   public function translateGlobalJsonFiles(): void
    {
        $sourcePath = base_path('resources/lang/en.json');
        if (!file_exists($sourcePath)) return;

        $sourceData = json_decode(file_get_contents($sourcePath), true);
        if (empty($sourceData)) return;

        foreach (self::SERVER_LOCALES as $locale => $langName) {
            // Kaynak dil İngilizce olduğu için İngilizceyi çevirme, atla
            if ($locale === 'en') continue;

            $targetPath = base_path("resources/lang/{$locale}.json");

            $chunks = array_chunk($sourceData, 15, true);
            $translatedJson = [];

            foreach ($chunks as $chunk) {
                // BULLETPROOF PROMPT: Llama'ya sol tarafın anahtar metin olduğunu netçe anlatıyoruz
                $dataPrompt = "You are a professional website translator. You are given a JSON object where the KEYS are the original English strings and the VALUES are the texts to be translated.\n" .
                              "Translate the VALUES into language: '{$locale}' ({$langName}).\n" .
                              "CRITICAL DIRECTION:\n" .
                              "1. Do NOT alter, translate, or modify the KEYS. The keys must remain exactly as they are in the input.\n" .
                              "2. Keep placeholders like ':count' or ':value' exactly as they are in the translated values.\n" .
                              "3. Return ONLY the final translated JSON object, nothing else.\n\n" . 
                              json_encode($chunk, JSON_UNESCAPED_UNICODE);

                try {
                    // callGroq artık kendi içinde 4 kere otomatik deniyor, o yüzden direkt çağırıyoruz
                    $chunkResult = $this->callGroq($dataPrompt);
                    if (is_array($chunkResult) && !empty($chunkResult)) {
                        $translatedJson = $translatedJson + $chunkResult;
                    } else {
                        $translatedJson = $translatedJson + $chunk; // Boş dönerse koruma amaçlı orijinali koy
                    }
                } catch (\Exception $e) {
                    // API tamamen öldüyse süreci çökertme, orijinal metni koru
                    $translatedJson = $translatedJson + $chunk;
                }

                usleep(500000); // 0.5 saniye diller arası soluklan
            }

            if (!is_dir(base_path('resources/lang'))) {
                mkdir(base_path('resources/lang'), 0755, true);
            }

            file_put_contents($targetPath, json_encode($translatedJson, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        }
    }

    private function callGroq(string $prompt, int $attempt = 1): array
    {
        $response = Http::timeout(60)
            ->withoutVerifying() 
            ->withToken($this->apiKey)
            ->post($this->url, [
                'model' => 'openai/gpt-oss-20b', 
                'messages' => [
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.1,
                'max_tokens' => 4096, 
                'response_format' => ['type' => 'json_object']
            ]);

        // 🚀 YOĞUNLUK VE SUNUCU HATALARINI HAVADA YAKALA
        // 429 (Rate Limit), 500, 503 (Over Capacity) veya yanıt içinde "over capacity" geçiyorsa
        if ($response->status() === 429 || $response->status() === 500 || $response->status() === 503 || str_contains($response->body(), 'over capacity')) {
            if ($attempt >= 4) { // En fazla 4 kere şans tanı
                throw new \Exception('Groq API sürekli meşgul veya limit aşımı: ' . $response->body());
            }

            // Kademeli bekleme süresi (1. denemede 15sn, 2. denemede 30sn, 3. denemede 45sn bekler)
            $sleepTime = $attempt * 15; 
            sleep($sleepTime); 

            return $this->callGroq($prompt, $attempt + 1); // Yeniden dene
        }

        if (!$response->successful()) {
            throw new \Exception('Groq API Hatası: ' . $response->body());
        }

        $result = $response->json();
        $text = $result['choices'][0]['message']['content'] ?? '{}';

        return json_decode(trim($text), true) ?? [];
    }
}

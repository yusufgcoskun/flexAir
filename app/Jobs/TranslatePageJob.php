<?php

namespace App\Jobs;

use App\Models\Page;
use App\Services\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TranslatePageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Kuyrukta hata oluşursa en fazla 5 kez tekrar denesin
    public int $tries = 5; 
    
    // 🚀 Hata aldığında (429 yediğinde) Groq sayacının sıfırlanması için tam 60 saniye BEKLE, sonra dene!
    public int $backoff = 60;

    // 🚀 Zaman aşımını 300 saniyeye (5 dakika) çıkarıyoruz ki callGroq içindeki sleep'ler yüzünden Laravel job'ı yarıda öldürmesin
    public int $timeout = 300; 

    public function __construct(
        public int $pageId,
        public string $locale,
        public string $langName
    ) {}

    public function handle(TranslationService $translator): void
    {
        $page = Page::find($this->pageId);

        if (!$page) {
            return;
        }

        try {
            $translator->translatePageToLocale($page, $this->locale, $this->langName);
        } catch (\Exception $e) {
            Log::error("Çeviri Job Hatası [Sayfa: {$this->pageId}, Dil: {$this->locale}]: " . $e->getMessage());
            throw $e; // Laravel'in backoff ve tries mekanizmasının çalışması için bu şart!
        }
    }
}
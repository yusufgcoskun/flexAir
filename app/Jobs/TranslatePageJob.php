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

    public int $tries = 5;
    public array $backoff = [60, 300, 900, 1500];
    public int $timeout = 300;

    // Kaç kez tüm 5 deneme hakkı tükendi ve kendi kendini yeniden zamanladı
    public int $round = 1;

    // En fazla kaç "tur" kendini yeniden zamanlasın (her tur ~5 deneme + son çare bekleme)
    private const MAX_ROUNDS = 4;

    public function __construct(
        public int $pageId,
        public string $locale,
        public string $langName,
        int $round = 1
    ) {
        $this->round = $round;
    }

    public function handle(TranslationService $translator): void
    {
        $page = Page::find($this->pageId);

        if (!$page) {
            return;
        }

        try {
            $translator->translatePageToLocale($page, $this->locale, $this->langName);
        } catch (\Exception $e) {
            Log::error("Çeviri Job Hatası [Sayfa: {$this->pageId}, Dil: {$this->locale}, Tur: {$this->round}]: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * tries hakkı (5 deneme) tamamen tükendiğinde Laravel bunu otomatik çağırır.
     * Cron'a ihtiyaç duymadan, kendi kendini birkaç saat sonrasına yeniden zamanlıyoruz.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("Çeviri Job {$this->round}. turda tükendi [Sayfa: {$this->pageId}, Dil: {$this->locale}]: " . $exception->getMessage());

        app(TranslationService::class)->markPermanentlyFailed($this->pageId, $this->locale);

        if ($this->round < self::MAX_ROUNDS) {
            self::dispatch($this->pageId, $this->locale, $this->langName, $this->round + 1)
                ->delay(now()->addHours(2)); // 2 saat sonra yeni bir 5-deneme turu başlasın

            Log::info("Yeni tur ({$this->round}->" . ($this->round + 1) . ") 2 saat sonrasına planlandı [Sayfa: {$this->pageId}, Dil: {$this->locale}]");
        } else {
            Log::warning("MAX_ROUNDS aşıldı, otomatik yeniden deneme durduruldu [Sayfa: {$this->pageId}, Dil: {$this->locale}]. Manuel retranslate gerekir.");
        }
    }
}
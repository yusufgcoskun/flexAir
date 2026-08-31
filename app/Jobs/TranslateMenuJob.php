<?php

namespace App\Jobs;

use App\Models\Menu;
use App\Services\TranslationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class TranslateMenuJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // Kuyrukta hata oluşursa en fazla 5 kez tekrar denesin
    public int $tries = 5; 
    
    // 🚀 Groq rate-limit yediğinde tam 60 saniye BEKLE, sonra tekrar dene!
    public int $backoff = 60;

    // Zaman aşımı koruması (5 dakika)
    public int $timeout = 300; 

    public function __construct(
        public int $menuId,
        public string $locale,
        public string $langName
    ) {}

    public function handle(TranslationService $translator): void
    {
        $menu = Menu::find($this->menuId);

        Log::info('Menu translation job started', [
            'menu_id' => $this->menuId,
            'locale' => $this->locale,
            'lang_name' => $this->langName,
            'menu_exists' => (bool) $menu,
        ]);

        if (!$menu) {
            Log::warning('Menu translation job skipped because menu not found', [
                'menu_id' => $this->menuId,
                'locale' => $this->locale,
            ]);
            return;
        }

        try {
            // Servis içindeki tekil dil çeviriciyi tetikliyoruz
            $translator->translateMenuToLocale($menu, $this->locale, $this->langName);
            Log::info('Menu translation job completed', [
                'menu_id' => $this->menuId,
                'locale' => $this->locale,
            ]);
        } catch (\Exception $e) {
            Log::error('Menu translation job failed', [
                'menu_id' => $this->menuId,
                'locale' => $this->locale,
                'lang_name' => $this->langName,
                'message' => $e->getMessage(),
            ]);
            throw $e; // Laravel'in backoff ve tries mekanizmasının çalışması için fırlatıyoruz
        }
    }
}
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Page;
use App\Services\TranslationService;

class BulkTranslate extends Command
{
    protected $signature = 'pages:translate-all';
    protected $description = 'Tüm aktif sayfaları ilk çalıştırma için 15 dile çevirir.';

    public function handle(TranslationService $translator)
    {
        $pages = Page::where('is_active', true)->get();
        $this->info(count($pages) . " sayfa için toplu çeviri başlıyor...");

        foreach ($pages as $page) {
            $this->warn("\n👉 Sayfa: {$page->title} işleniyor...");

            foreach (TranslationService::SERVER_LOCALES as $locale => $langName) {
                try {
                    $translator->translatePageToLocale($page, $locale, $langName);
                    $this->info("  ✅ {$locale} dili başarıyla veritabanına yazıldı.");
                } catch (\Throwable $e) {
                    $this->error("  ❌ {$locale} hatası: " . $e->getMessage());
                }

                sleep(4); 
            }
        }

        // 🚀 İŞTE BURAYA EKLENDİ: Sabit metinlerin çeviri tetiği
        $this->warn("\n---------------------------------------------------------");
        $this->info("Sıra sabit metinlerde! resources/lang/en.json okunuyor...");
        
        try {
            $translator->translateGlobalJsonFiles();
            $this->info("  ✅ Sabit metinler (en.json) 15 dile otomatik çoğaltıldı!");
        } catch (\Throwable $e) {
            $this->error("  ❌ JSON Dosya Çeviri Hatası: " . $e->getMessage());
        }

        $this->info("\n🎉 İlk çalıştırma başarıyla tamamlandı! Tüm diller veritabanında.");
    }
}
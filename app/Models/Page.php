<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Services\TranslationService;

class Page extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'data',
        'content',
        'template',
        'is_active',
    ];

    protected $casts = [
        'data'      => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Model Olaylarını Dinleme (Tam Otomasyon)
     */
    protected static function booted()
    {
        // Sayfa her oluşturulduğunda veya güncellendiğinde tetiklenir
        static::saved(function ($page) {
            // Sadece çevrilecek kritik alanlar değiştiyse kuyruğu tetikle (API maliyet koruması)
            if ($page->wasRecentlyCreated || $page->isDirty(['title', 'data', 'content'])) {
                
                // Servisimizi çağırıp 15 dil için mikro-job'ları otomatik kuyruğa fırlatıyoruz
                app(TranslationService::class)->dispatchTranslationsForPage($page->id);
                
            }
        });
    }

    /* RELATIONS */
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function translations()
    {
        return $this->hasMany(PageTranslation::class);
    }

    public function translation(string $locale)
    {
        return $this->translations()->where('locale', $locale)->where('status', 'done')->first();
    }

    /**
     * data JSON içinden doğrudan erişim
     */
    public function getData(string $key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }
}
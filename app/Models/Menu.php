<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Page;
use App\Models\MenuTranslation;

class Menu extends Model
{
    protected $fillable = [
        'title', 'slug', 'type', 'page_id', 'url', 'parent_id', 'order', 'is_active'
    ];

    /* RELATIONS */

    public function page() { return $this->belongsTo(Page::class); }
    public function children() { return $this->hasMany(Menu::class, 'parent_id')->orderBy('order'); }
    public function childrenRecursive() { return $this->children()->with(['page', 'childrenRecursive']); }

    // Çeviri Tablosuyla İlişki
    public function translations() { return $this->hasMany(MenuTranslation::class); }
    
    // Aktif dile ait tekil çeviri (Performans için süperdir)
    public function translation() { return $this->hasOne(MenuTranslation::class)->where('locale', app()->getLocale()); }

    /* ACCESSORS */

    // $menu->translated_title yazınca dili otomatik koklar
    public function getTranslatedTitleAttribute()
    {
        return $this->translation ? $this->translation->title : $this->title;
    }

    // $menu->link yazınca URL dil prefiksini (/es/, /tr/) otomatik ekler
    public function getLinkAttribute()
    {
        $locale = app()->getLocale();
        $defaultLocale = config('app.locale', 'en');

        if ($this->type === 'static') {
            $staticUrl = $this->translation && $this->translation->url ? $this->translation->url : $this->url;
            return $staticUrl ?: '#';
        }

        if ($this->url) { return $this->url; }

        if ($this->page) {
            if ($locale === $defaultLocale) { return '/' . $this->page->slug; }

            // Sayfanın o dildeki slug çevirisini bul
            $pageTranslation = $this->page->translations->where('locale', $locale)->first();
            if ($pageTranslation && $pageTranslation->slug) {
                return '/' . $locale . '/' . $pageTranslation->slug;
            }
            return '/' . $this->page->slug;
        }
        return '#';
    }

    public function getTitleAttribute($value)
    {
        $locale = app()->getLocale(); // Mevcut aktif dil (örn: 'tr')

        // 1. Eğer translations ilişkisi eager-load ile zaten yüklenmişse hafızadan (N+1 yaratmadan) oku
        if ($this->relationLoaded('translations')) {
            $translation = $this->translations->where('locale', $locale)->first();
            if ($translation) {
                return $translation->title;
            }
        }

        // 2. Eğer ilişki yüklenmemişse (alt menülerde yaşadığın senaryo), veritabanına anlık mini bir sorgu atıp getir
        $translation = $this->translations()->where('locale', $locale)->first();
        
        if ($translation) {
            return $translation->title;
        }

        // 3. Hiçbir çeviri bulunamazsa mecburen ana tablodaki orijinal değeri ("Contact") dön
        return $value;
    }
}
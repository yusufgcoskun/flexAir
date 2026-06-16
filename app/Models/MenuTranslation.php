<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuTranslation extends Model
{
    protected $fillable = [
        'menu_id',
        'locale',
        'title',
        'url'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function translations()
    {
        return $this->hasMany(MenuTranslation::class, 'menu_id');
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }

    /* KRİTİK DOKUNUŞ BURASI: 
    İlişki kendi kendini tekrar ederken (recursive), her alt adımda 
    çevirileri de zincirleme olarak peşine takmasını söylüyoruz.
    */
    public function childrenRecursive()
    {
        return $this->children()->with(['translations', 'childrenRecursive']);
    }
}
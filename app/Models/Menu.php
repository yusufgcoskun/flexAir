<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Page;

class Menu extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'type',
        'page_id',
        'url',
        'parent_id',
        'order',
        'is_active'
    ];

    /* RELATIONS */

    public function page()
    {
        return $this->belongsTo(Page::class);
    }

    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('order');
    }

    public function childrenRecursive()
    {
        return $this->children()->with('childrenRecursive');
    }

    /* ACCESSOR */

    public function getLinkAttribute()
    {
        if ($this->type === 'static') {
            return $this->url ?: '#';
        }

        // dynamic
        if ($this->url) {
            return $this->url;
        }

        return $this->page ? '/' . $this->page->slug : '#';
    }
}
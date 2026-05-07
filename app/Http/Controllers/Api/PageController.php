<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Page;

class PageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX — Admin panel liste
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        return Page::select('id', 'title', 'slug', 'template', 'is_active', 'updated_at')
            ->orderBy('title')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW — Frontend: slug ile sayfa getir
    |--------------------------------------------------------------------------
    */
    public function show($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Template'e göre blade: resources/views/templates/{template}.blade.php
        return view('templates.' . $page->template, compact('page'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT — Admin panel düzenleme view'ı
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.page-edit', compact('page'));
    }

    /*
    |--------------------------------------------------------------------------
    | STORE — Yeni sayfa oluştur
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:100',
            'slug'      => 'required|string|max:100|unique:pages,slug',
            'type'      => 'nullable|in:dynamic,static',
            'template'  => 'required|string|max:50',
            'content'   => 'nullable|string',
            'data'      => 'nullable|array',
            'is_active' => 'boolean',
        ], [
            'title.required'    => 'Sayfa başlığı gereklidir.',
            'slug.required'     => 'Slug gereklidir.',
            'slug.unique'       => 'Bu slug zaten kullanılıyor.',
            'template.required' => 'Şablon seçimi zorunludur.',
        ]);

        $page = Page::create($validated);

        return response()->json([
            'message' => 'Sayfa başarıyla oluşturuldu.',
            'page'    => $page,
        ], 201);
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE — Sayfa güncelle
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $validated = $request->validate([
            'title'     => 'sometimes|required|string|max:100',
            'slug'      => 'sometimes|required|string|max:100|unique:pages,slug,' . $id,
            'type'      => 'nullable|in:dynamic,static',
            'template'  => 'sometimes|required|string|max:50',
            'content'   => 'nullable|string',
            'data'      => 'nullable|array',
            'is_active' => 'boolean',
        ], [
            'title.required' => 'Sayfa başlığı gereklidir.',
            'slug.unique'    => 'Bu slug zaten kullanılıyor.',
        ]);

        $page->update($validated);

        return response()->json([
            'message' => 'Sayfa başarıyla güncellendi.',
            'page'    => $page->fresh(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DESTROY — Sayfa sil
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);

        // Menüde bağlı sayfa varsa uyar
        if ($page->menus()->exists()) {
            return response()->json([
                'message' => 'Bu sayfa menülerde kullanılıyor. Önce menü bağlantısını kaldırın.',
            ], 422);
        }

        $page->delete();

        return response()->json(['message' => 'Sayfa başarıyla silindi.']);
    }

    /*
    |--------------------------------------------------------------------------
    | TOGGLE ACTIVE — Aktif/Pasif geçiş
    |--------------------------------------------------------------------------
    */
    public function toggleActive($id)
    {
        $page = Page::findOrFail($id);
        $page->update(['is_active' => !$page->is_active]);

        return response()->json([
            'message'   => 'Sayfa durumu güncellendi.',
            'is_active' => $page->is_active,
        ]);
    }
}
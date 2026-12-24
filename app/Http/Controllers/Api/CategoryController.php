<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Services\TranslationService;

class CategoryController extends Controller
{

    public function index(Request $request)
    {
        $query = Category::withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name');

        // ?page verilirse 10'arlı sayfalar, verilmezse hepsi (ürün formundaki seçim kutusu için)
        return $request->has('page') ? $query->paginate(config('const.per_page', 10)) : $query->get();
    }

    public function show($id){
        $category = Category::where('id',$id)->firstOrFail();

        if($category->isEmpty())
            return response()->json(['error' => 'Category not found!'], 404);
        else
            return response()->json($category, 200);

    }

    public function store(Request $request, TranslationService $translator)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:100|not_regex:/<[^>]*>/',
            'slug'             => 'nullable|string|max:255',
            'description'      => 'nullable|string|not_regex:/<[^>]*>/',
            'meta_title'       => 'nullable|string|max:255|not_regex:/<[^>]*>/',
            'meta_description' => 'nullable|string|not_regex:/<[^>]*>/',
            'sort_order'       => 'sometimes|integer|min:0',
            'is_active'        => 'boolean',
        ]);

        if (filled($validated['slug'] ?? null)) {
            // Elle yazıldı: temizle, doluysa hata ver
            $slug = Category::normalizeSlug($validated['slug']);

            if ($slug === '' || Category::slugExists($slug)) {
                throw ValidationException::withMessages([
                    'slug' => ['This slug is invalid or already in use.'],
                ]);
            }

            $validated['slug'] = $slug;
        } else {
            // Boş bırakıldı: isimden üret, doluysa -1, -2 ekle
            $validated['slug'] = Category::makeSlug(null, $validated['name']);
        }

        $category = Category::create($validated);
        $translator->dispatchTranslationsForCategory($category->id);

        return response()->json([
            'message'                => 'Category created.',
            'category'               => $category->loadCount('products'),
            'translation_dispatched' => true,
        ], 201);

        return response()->json([
            'message'  => 'Category created.',
            'category' => $category->loadCount('products'),
        ], 201);
    }

    public function update(Request $request, $id, TranslationService $translator)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name'             => 'sometimes|required|string|max:100|not_regex:/<[^>]*>/',
            'slug'             => 'sometimes|required|string|max:255',
            'description'      => 'nullable|string|not_regex:/<[^>]*>/',
            'meta_title'       => 'nullable|string|max:255|not_regex:/<[^>]*>/',
            'meta_description' => 'nullable|string|not_regex:/<[^>]*>/',
            'sort_order'       => 'sometimes|integer|min:0',
            'is_active'        => 'boolean',
        ]);

        if (array_key_exists('slug', $validated)) {
            $slug = Category::normalizeSlug($validated['slug']);

            if ($slug === '' || Category::slugExists($slug, (int) $id)) {
                throw ValidationException::withMessages([
                    'slug' => ['This slug is invalid or already in use.'],
                ]);
            }

            $validated['slug'] = $slug;
        }

        $translatableFields = ['name', 'description', 'meta_title', 'meta_description'];

        $category->fill($validated);
        $needsTranslation = $category->isDirty($translatableFields);
        $category->save();

        if ($needsTranslation) {
            $translator->dispatchTranslationsForCategory($category->id);
        }

        return response()->json([
            'message'                => 'Category updated.',
            'category'               => $category->fresh()->loadCount('products'),
            'translation_dispatched' => $needsTranslation,
        ]);

        return response()->json([
            'message'  => 'Category updated.',
            'category' => $category->fresh()->loadCount('products'),
        ]);
    }

    public function destroy($id)
    {
        $category = Category::withCount('products')->findOrFail($id);

        // İçinde ürün olan kategori sessizce silinmez
        if ($category->products_count > 0) {
            return response()->json([
                'message' => "This category has {$category->products_count} product(s). Move or delete them first.",
            ], 422);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted.']);
    }
}
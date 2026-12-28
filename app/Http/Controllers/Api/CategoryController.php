<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\TranslationService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // Sayfalı görünümde Ana Kategoriler + altındaki Alt Kategoriler ağaç halinde döner
        if ($request->has('page')) {
            return Category::roots()
                ->with([
                    'children' => fn ($q) => $q->withCount('products')->orderBy('sort_order')->orderBy('name'),
                ])
                ->withCount(['products', 'children'])
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(config('const.per_page', 10));
        }

        // Seçim kutuları için: Ana Kategoriler ve hemen altlarında kendi Alt Kategorileri düz liste olarak döner
        $roots = Category::roots()
            ->with([
                'children' => fn ($q) => $q->with('parent:id,name')->withCount('products')->orderBy('sort_order')->orderBy('name'),
            ])
            ->withCount(['products', 'children'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $flat = [];
        foreach ($roots as $root) {
            $children = $root->children;
            $root->unsetRelation('children');
            $flat[] = $root;
            foreach ($children as $child) {
                $flat[] = $child;
            }
        }

        return response()->json($flat);
    }

    public function show($id)
    {
        return Category::with(['parent:id,name', 'children:id,parent_id,name,slug,sort_order,is_active'])
            ->withCount(['products', 'children'])
            ->findOrFail($id);
    }

    public function store(Request $request, TranslationService $translator)
    {
        $validated = $request->validate([
            'parent_id'  => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at')->whereNull('parent_id'),
            ],
            'name'       => 'required|string|max:100|not_regex:/<[^>]*>/',
            'slug'       => 'nullable|string|max:255',
            'sort_order' => 'sometimes|integer|min:0',
            'is_active'  => 'boolean',
        ], [
            'parent_id.exists' => 'Selected parent must be an existing main category.',
        ]);

        if (filled($validated['slug'] ?? null)) {
            $slug = Category::normalizeSlug($validated['slug']);

            if ($slug === '' || Category::slugExists($slug)) {
                throw ValidationException::withMessages([
                    'slug' => ['This slug is invalid or already in use.'],
                ]);
            }

            $validated['slug'] = $slug;
        } else {
            $validated['slug'] = Category::makeSlug(null, $validated['name']);
        }

        $category = Category::create($validated);
        $translator->dispatchTranslationsForCategory($category->id);

        return response()->json([
            'message'                => 'Category created.',
            'category'               => $category->loadCount(['products', 'children']),
            'translation_dispatched' => true,
        ], 201);
    }

    public function update(Request $request, $id, TranslationService $translator)
    {
        $category = Category::withCount('children')->findOrFail($id);

        $validated = $request->validate([
            'parent_id'  => [
                'nullable',
                'integer',
                Rule::notIn([(int) $category->id]),
                Rule::exists('categories', 'id')->whereNull('deleted_at')->whereNull('parent_id'),
            ],
            'name'       => 'sometimes|required|string|max:100|not_regex:/<[^>]*>/',
            'slug'       => 'sometimes|required|string|max:255',
            'sort_order' => 'sometimes|integer|min:0',
            'is_active'  => 'boolean',
        ], [
            'parent_id.not_in' => 'A category cannot be its own parent.',
            'parent_id.exists' => 'Selected parent must be an existing main category.',
        ]);

        if (! empty($validated['parent_id']) && $category->children_count > 0) {
            throw ValidationException::withMessages([
                'parent_id' => ['A main category that already has subcategories cannot become a subcategory.'],
            ]);
        }

        if (array_key_exists('slug', $validated)) {
            $slug = Category::normalizeSlug($validated['slug']);

            if ($slug === '' || Category::slugExists($slug, (int) $id)) {
                throw ValidationException::withMessages([
                    'slug' => ['This slug is invalid or already in use.'],
                ]);
            }

            $validated['slug'] = $slug;
        }

        $category->update($validated);
        $needsTranslation = $category->wasChanged(['name']);

        if ($needsTranslation) {
            $translator->dispatchTranslationsForCategory($category->id);
        }

        return response()->json([
            'message'                => 'Category updated.',
            'category'               => $category->fresh()->loadCount(['products', 'children']),
            'translation_dispatched' => $needsTranslation,
        ]);
    }

    public function destroy($id)
    {
        $category = Category::withCount(['products', 'children'])->findOrFail($id);

        if ($category->children_count > 0) {
            return response()->json([
                'message' => "This category has {$category->children_count} subcategory(ies). Move or delete them first.",
            ], 422);
        }

        if ($category->products_count > 0) {
            return response()->json([
                'message' => "This category has {$category->products_count} product(s). Move or delete them first.",
            ], 422);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted.']);
    }
}

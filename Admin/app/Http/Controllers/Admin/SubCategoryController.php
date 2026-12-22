<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SubCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $rootCategories = Category::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->with('childrenRecursive')
            ->get();

        $treeData = Category::where('level', '<=', 3)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name', 'parent_id', 'level']);

        $editing = null;
        if ($request->filled('edit')) {
            $editing = Category::find($request->integer('edit'));
        }

        return view('admin-sous_categories', compact('rootCategories', 'treeData', 'editing'));
    }

   public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'root_id'    => ['required', 'integer', 'exists:categories,id'],
            'level_1'    => ['required', 'string', 'max:150'],
            'level_2'    => ['nullable', 'string', 'max:150'],
            'level_3'    => ['nullable', 'string', 'max:150'],
            'level_4'    => ['nullable', 'string', 'max:150'],
            'image'      => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'attributes' => ['nullable', 'string', 'max:500'],
        ], [
            'image.required' => 'La photo de la sous-catégorie est obligatoire.',
            'image.image'    => 'Le fichier choisi doit être une image.',
            'image.mimes'    => 'Formats acceptés : JPG, JPEG, PNG ou WEBP.',
            'image.max'      => 'La photo ne doit pas dépasser 2 Mo.',
        ]);

        $root = Category::findOrFail($data['root_id']);
        $attributes = $this->parseAttributes($data['attributes'] ?? null);

        $imagePath = $request->file('image')->store('categories', 'public');

        $levels = [
            1 => isset($data['level_1']) ? trim($data['level_1']) : null,
            2 => isset($data['level_2']) ? trim($data['level_2']) : null,
            3 => isset($data['level_3']) ? trim($data['level_3']) : null,
            4 => isset($data['level_4']) ? trim($data['level_4']) : null,
        ];

        $deepestLevel = 1;
        foreach ([4, 3, 2, 1] as $lvl) {
            if (!empty($levels[$lvl])) {
                $deepestLevel = $lvl;
                break;
            }
        }

        $parent = $root;
        $createdCount = 0;

        for ($lvl = 1; $lvl <= $deepestLevel; $lvl++) {
            $name = $levels[$lvl];
            if (empty($name)) {
                continue;
            }

            $isLeaf = ($lvl === $deepestLevel);

            $existing = Category::where('parent_id', $parent->id)
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->first();

            if ($existing) {
                $updates = [];

                if ($isLeaf && !empty($attributes)) {
                    $updates['attributes'] = array_values(
                        array_unique(array_merge($existing->attributes ?? [], $attributes))
                    );
                }

                if ($isLeaf) {
                    if ($existing->image) {
                        Storage::disk('public')->delete($existing->image);
                    }
                    $updates['image'] = $imagePath;
                }

                if (!empty($updates)) {
                    $existing->update($updates);
                }

                $parent = $existing;
                continue;
            }

            $parent = Category::create([
                'name'       => $name,
                'slug'       => Category::uniqueSlug($name),
                'image'      => $isLeaf ? $imagePath : null,
                'parent_id'  => $parent->id,
                'level'      => $lvl,
                'attributes' => $isLeaf ? $attributes : [],
                'sort_order' => (int) Category::where('parent_id', $parent->id)->max('sort_order') + 1,
                'is_active'  => true,
            ]);
            $createdCount++;
        }

        return redirect()
            ->route('admin.sous_categories')
            ->with('success', $createdCount > 0
                ? "{$createdCount} sous-catégorie(s) ajoutée(s) sous « {$root->name} »."
                : 'Sous-catégorie mise à jour.');
    }
    

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:150'],
            'image'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'attributes' => ['nullable', 'string', 'max:500'],
        ]);

        $updates = [
            'name'       => trim($data['name']),
            'slug'       => Category::uniqueSlug($data['name'], $category->id),
            'attributes' => $this->parseAttributes($data['attributes'] ?? null),
        ];

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $updates['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($updates);

        return redirect()
            ->route('admin.sous_categories')
            ->with('success', 'Sous-catégorie mise à jour.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if (is_null($category->parent_id)) {
            return redirect()
                ->route('admin.sous_categories')
                ->withErrors(['delete' => 'Les catégories générales se gèrent depuis la page Catégories.']);
        }

        if ($category->children()->exists()) {
            return redirect()
                ->route('admin.sous_categories')
                ->withErrors(['delete' => 'Supprimez d’abord les niveaux inférieurs de cette sous-catégorie.']);
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()
            ->route('admin.sous_categories')
            ->with('success', 'Sous-catégorie supprimée.');
    }

    private function parseAttributes(?string $raw): array
    {
        if (!$raw) {
            return [];
        }

        return collect(explode(',', $raw))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}
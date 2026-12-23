<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryAttribute;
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
            $editing = Category::with('visualAttributes')->find($request->integer('edit'));
        }

        return view('admin-sous_categories', compact('rootCategories', 'treeData', 'editing'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'root_id'      => ['required', 'integer', 'exists:categories,id'],
            'level_1'      => ['required', 'string', 'max:150'],
            'level_2'      => ['nullable', 'string', 'max:150'],
            'level_3'      => ['nullable', 'string', 'max:150'],
            'level_4'      => ['nullable', 'string', 'max:150'],
            'image'        => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'attr_names'   => ['nullable', 'array'],
            'attr_names.*' => ['nullable', 'string', 'max:120'],
            'attr_images'  => ['nullable', 'array'],
            'attr_images.*'=> ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'image.required' => 'La photo de la sous-catégorie est obligatoire.',
        ]);

        $attrNames = $data['attr_names'] ?? [];
        $attrFiles = $request->file('attr_images', []);

        foreach ($attrNames as $i => $attrName) {
            $clean = trim((string) $attrName);
            if ($clean !== '' && empty($attrFiles[$i])) {
                return back()
                    ->withInput()
                    ->withErrors(["attr_images.$i" => "La photo est obligatoire pour l'attribut « {$clean} »."]);
            }
        }

        $root = Category::findOrFail($data['root_id']);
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
        $leafCategory = null;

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
                if ($isLeaf) {
                    if ($existing->image) {
                        Storage::disk('public')->delete($existing->image);
                    }
                    $existing->update(['image' => $imagePath]);
                }
                $parent = $existing;
            } else {
                $parent = Category::create([
                    'name'       => $name,
                    'slug'       => Category::uniqueSlug($name),
                    'image'      => $isLeaf ? $imagePath : $imagePath,
                    'parent_id'  => $parent->id,
                    'level'      => $lvl,
                    'attributes' => [],
                    'sort_order' => (int) Category::where('parent_id', $parent->id)->max('sort_order') + 1,
                    'is_active'  => true,
                ]);
            }

            if ($isLeaf) {
                $leafCategory = $parent;
            }
        }

        if ($leafCategory) {
            foreach ($attrNames as $i => $attrName) {
                $clean = trim((string) $attrName);
                if ($clean === '' || empty($attrFiles[$i])) {
                    continue;
                }

                $attrPath = $attrFiles[$i]->store('categories/attributes', 'public');
                CategoryAttribute::create([
                    'category_id' => $leafCategory->id,
                    'name'        => $clean,
                    'image'       => $attrPath,
                    'sort_order'  => $i,
                ]);
            }
        }

        return redirect()
            ->route('admin.sous_categories')
            ->with('success', "Sous-catégorie et photos enregistrées sous « {$root->name} ».");
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $rules = [
            'name'           => ['required', 'string', 'max:150'],
            'image'          => [$category->image ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'new_attr_name'  => ['nullable', 'string', 'max:120'],
            'new_attr_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];

        $data = $request->validate($rules, [
            'image.required' => 'Cette sous-catégorie n’a pas encore de photo : veuillez en ajouter une.',
        ]);

        $updates = [
            'name' => trim($data['name']),
            'slug' => Category::uniqueSlug($data['name'], $category->id),
        ];

        if ($request->hasFile('image')) {
            if ($category->image) {
                Storage::disk('public')->delete($category->image);
            }
            $updates['image'] = $request->file('image')->store('categories', 'public');
        }

        $category->update($updates);

        $newAttrName = trim((string) ($data['new_attr_name'] ?? ''));
        if ($newAttrName !== '') {
            if (!$request->hasFile('new_attr_image')) {
                return back()
                    ->withInput()
                    ->withErrors(['new_attr_image' => 'La photo est obligatoire pour ajouter un attribut visuel.']);
            }

            CategoryAttribute::create([
                'category_id' => $category->id,
                'name'        => $newAttrName,
                'image'       => $request->file('new_attr_image')->store('categories/attributes', 'public'),
                'sort_order'  => (int) $category->visualAttributes()->max('sort_order') + 1,
            ]);
        }

        return redirect()
            ->route('admin.sous_categories')
            ->with('success', 'Sous-catégorie mise à jour.');
    }

    public function destroyAttribute(CategoryAttribute $attribute): RedirectResponse
    {
        if ($attribute->image) {
            Storage::disk('public')->delete($attribute->image);
        }
        $attribute->delete();

        return redirect()
            ->route('admin.sous_categories')
            ->with('success', 'Attribut visuel supprimé.');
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

        foreach ($category->visualAttributes as $attr) {
            if ($attr->image) {
                Storage::disk('public')->delete($attr->image);
            }
        }

        if ($category->image) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()
            ->route('admin.sous_categories')
            ->with('success', 'Sous-catégorie supprimée.');
    }
}
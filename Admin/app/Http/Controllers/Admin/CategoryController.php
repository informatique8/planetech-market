<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::with('parent')
            ->withCount('children')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $parents = Category::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $editingCategory = null;
        if ($request->filled('edit')) {
            $editingCategory = Category::find($request->integer('edit'));
        }

        return view('admin-categories', compact('categories', 'parents', 'editingCategory'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ]);

        Category::create([
            'name'       => trim($data['name']),
            'slug'       => Category::uniqueSlug($data['name']),
            'parent_id'  => null,
            'attributes' => [],
            'sort_order' => (int) Category::max('sort_order') + 1,
            'is_active'  => true,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Catégorie créée.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ]);

        $category->update([
            'name' => trim($data['name']),
            'slug' => Category::uniqueSlug($data['name'], $category->id),
        ]);

        return redirect()->route('admin.categories')->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return redirect()
                ->route('admin.categories')
                ->withErrors(['delete' => 'Impossible de supprimer une catégorie qui contient des sous-catégories.']);
        }

        $category->delete();

        return redirect()->route('admin.categories')->with('success', 'Catégorie supprimée.');
    }
}
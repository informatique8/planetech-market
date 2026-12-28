<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    private function categories()
    {
        return Category::with('children')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    public function index($c = null)
    {
        $categories = $this->categories();
        $parent = null;

        if ($c !== null) {
            $parent = $categories->get((int) $c);
            abort_unless($parent, 404);
        }

        $products = Product::where('statut', 'publie')
            ->when($parent, fn ($q) => $q->where('categorie', $parent->name))
            ->latest()
            ->get();

        return view('catalogue', compact('categories', 'products'));
    }

    public function subcategory($c, $s)
    {
        $parent = $this->categories()->get((int) $c);
        abort_unless($parent, 404);

        $subcategory = $parent->children->get((int) $s);
        abort_unless($subcategory, 404);

        $products = Product::where('statut', 'publie')
            ->where('categorie', $parent->name)
            ->where('sous_categorie', $subcategory->name)
            ->latest()
            ->get();

        $categories = $this->categories();
        
        return view('catalogue', compact('categories', 'parent', 'subcategory', 'products'));
    }
}
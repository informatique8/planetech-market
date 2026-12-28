<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('children')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $products = Product::where('statut', 'publie')
            ->latest()
            ->get();

        return view('catalogue', compact('categories', 'products'));
    }

    public function subcategory($c, $s)
    {
        $categories = Category::with('children')
            ->where('is_active', true)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $parent = $categories->get((int) $c);

        abort_unless($parent, 404);

        $subcategory = $parent->children->get((int) $s);

        abort_unless($subcategory, 404);

        $products = Product::where('categorie', $parent->name)
    ->where('sous_categorie', $subcategory->name)
    ->latest()
    ->get();

        return view('catalogue-sous-categorie', compact(
            'parent',
            'subcategory',
            'products'
        ));
    }
}

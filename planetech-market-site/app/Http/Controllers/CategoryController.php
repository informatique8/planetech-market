<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request, ?string $slug = null)
{
    $categories = Category::with('children')
        ->where('is_active', true)
        ->whereNull('parent_id')
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    $activeSlug = $slug ?: $request->string('categorie')->toString();
    $currentCategory = null;

    $productsQuery = Product::query();

    if ($activeSlug !== '') {
        $currentCategory = Category::where('slug', $activeSlug)
            ->where('is_active', true)
            ->first();

        $terms = collect([
            $activeSlug,
            str_replace('-', ' ', $activeSlug),
            $currentCategory?->name,
            $currentCategory?->slug,
        ])->filter()->map(fn ($v) => Str::lower(trim((string) $v)))->unique();

        $productsQuery->where(function ($q) use ($terms) {
            foreach ($terms as $term) {
                $escaped = addcslashes($term, '%_\\');
                $q->orWhereRaw('LOWER(COALESCE(categorie, "")) LIKE ?', ['%' . $escaped . '%'])
                    ->orWhereRaw('LOWER(COALESCE(sous_categorie, "")) LIKE ?', ['%' . $escaped . '%'])
                    ->orWhereRaw('LOWER(COALESCE(attributs, "")) LIKE ?', ['%' . $escaped . '%']);
            }
        });
    }

    if ($request->filled('q')) {
        $search = Str::lower(trim($request->string('q')->toString()));
        $escaped = addcslashes($search, '%_\\');
        $productsQuery->where(function ($q) use ($escaped) {
            $q->whereRaw('LOWER(nom) LIKE ?', ['%' . $escaped . '%'])
                ->orWhereRaw('LOWER(sku) LIKE ?', ['%' . $escaped . '%']);
        });
    }

    $products = $productsQuery->latest()->paginate(20)->withQueryString();

    return view('catalogue', compact('categories', 'products', 'currentCategory'));
}
}
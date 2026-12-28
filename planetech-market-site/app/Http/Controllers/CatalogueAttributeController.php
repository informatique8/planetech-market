<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryAttribute;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CatalogueAttributeController extends Controller
{
    public function show(Request $request, string $categorySlug, string $attributeSlug): View
    {
        $category = Category::where('slug', $categorySlug)
            ->where('is_active', true)
            ->firstOrFail();

        $categoryIds = $this->collectCategoryIds($category);

        $siblingAttributes = CategoryAttribute::whereIn('category_id', $categoryIds)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $attribute = null;
        if (Schema::hasColumn('category_attributes', 'slug')) {
            $attribute = $siblingAttributes->firstWhere('slug', $attributeSlug);
        }
        if (! $attribute) {
            $attribute = $siblingAttributes->first(
                fn ($item) => Str::slug($item->name) === $attributeSlug
                    || (ctype_digit($attributeSlug) && (int) $item->id === (int) $attributeSlug)
            );
        }

        $matchingChildren = collect();
        if (! $attribute) {
            $normalizedSlugName = Str::lower(str_replace('-', ' ', $attributeSlug));

            $matchingChildren = Category::where('is_active', true)
                ->whereIn('id', $categoryIds)
                ->where(function ($q) use ($attributeSlug, $normalizedSlugName) {
                    $q->where('slug', $attributeSlug)
                        ->orWhereRaw('LOWER(name) = ?', [$normalizedSlugName]);
                })
                ->get();
        }

        $childCategory = $matchingChildren->first();

        abort_unless($attribute || $matchingChildren->isNotEmpty(), 404);

        $productsQuery = Product::query();

        if ($attribute) {
            $terms = $this->normalizeTerms([
                (string) $attribute->id,
                $attribute->name,
                Str::slug($attribute->name),
            ]);

            $this->applyAttributeFilter($productsQuery, $terms);
        } else {
            $allChildIds = $matchingChildren
                ->flatMap(fn ($child) => $this->collectCategoryIds($child))
                ->unique()
                ->values()
                ->all();

            $childCategories = Category::whereIn('id', $allChildIds)->get(['id', 'slug', 'name']);

            $childTerms = $this->normalizeTerms(
                $childCategories->flatMap(fn ($c) => [
                    (string) $c->id,
                    $c->slug,
                    $c->name,
                    Str::slug($c->name),
                ])->all()
            );

            $this->applyMultiTagFilter($productsQuery, $childTerms);
        }

        if ($request->filled('q')) {
            $this->applySearchFilter($productsQuery, $request->string('q')->toString());
        }

        $products = $productsQuery->latest()->paginate(20)->withQueryString();

        $currentLabel = $attribute?->name ?? $childCategory->name;
        $siblingCategories = Category::where('parent_id', $category->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('catalogue-attribut', [
            'category'          => $category,
            'attribute'         => $attribute,
            'childCategory'     => $childCategory,
            'matchingChildren'  => $matchingChildren,
            'currentLabel'      => $currentLabel,
            'siblingAttributes' => $siblingAttributes,
            'siblingCategories' => $siblingCategories,
            'products'          => $products,
        ]);
    }

    private function applyAttributeFilter($query, array $terms): void
    {
        if (empty($terms)) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where(function ($q) use ($terms) {
            foreach ($terms as $term) {
                $escaped = addcslashes($term, '%_\\');
                $q->orWhereRaw('LOWER(COALESCE(attributs, "")) LIKE ?', ['%' . $escaped . '%']);
            }
        });
    }

    private function applyMultiTagFilter($query, array $terms): void
    {
        if (empty($terms)) {
            $query->whereRaw('1 = 0');
            return;
        }

        $query->where(function ($q) use ($terms) {
            foreach ($terms as $term) {
                $escaped = addcslashes($term, '%_\\');
                $q->orWhereRaw('LOWER(COALESCE(categorie, "")) LIKE ?', ['%' . $escaped . '%'])
                    ->orWhereRaw('LOWER(COALESCE(sous_categorie, "")) LIKE ?', ['%' . $escaped . '%'])
                    ->orWhereRaw('LOWER(COALESCE(attributs, "")) LIKE ?', ['%' . $escaped . '%']);
            }
        });
    }

    private function applySearchFilter($query, string $search): void
    {
        $escaped = addcslashes(mb_strtolower($search), '%_\\');
        $query->where(function ($q) use ($escaped) {
            $q->whereRaw('LOWER(nom) LIKE ?', ['%' . $escaped . '%'])
                ->orWhereRaw('LOWER(sku) LIKE ?', ['%' . $escaped . '%']);
        });
    }

    private function normalizeTerms(array $values): array
    {
        return collect($values)
            ->filter(fn ($v) => filled($v))
            ->map(fn ($v) => Str::lower(Str::ascii(trim((string) $v))))
            ->unique()
            ->values()
            ->all();
    }

    private function collectCategoryIds(Category $root): array
    {
        $ids = [$root->id];
        $stack = [$root];

        while (! empty($stack)) {
            $current = array_pop($stack);
            $children = Category::where('parent_id', $current->id)->get(['id', 'parent_id']);

            foreach ($children as $child) {
                $ids[] = $child->id;
                $stack[] = $child;
            }
        }

        return array_values(array_unique($ids));
    }
}
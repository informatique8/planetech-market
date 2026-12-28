<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get();

        return view('vendeur.catalogue', compact('products'));
    }

    public function create()
{
    $arbre = $this->arbreCategories();

    return view('vendeur.produit-edit', compact('arbre'));
}

private function arbreCategories(): array
{
    return Category::whereNull('parent_id')
        ->where('is_active', true)
        ->with(['children' => fn ($q) => $q->where('is_active', true)])
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get()
        ->mapWithKeys(fn ($categorie) => [
            $categorie->name => $categorie->children->mapWithKeys(fn ($sous) => [
                $sous->name => $this->nomsAttributs($sous->getAttribute('attributes')),
            ])->all(),
        ])
        ->all();
}

private function nomsAttributs(?array $attributs): array
{
    return collect($attributs ?? [])
        ->map(fn ($valeur, $cle) => is_string($cle)
            ? $cle
            : (is_array($valeur) ? ($valeur['name'] ?? $valeur['nom'] ?? $valeur['label'] ?? null) : $valeur))
        ->filter()
        ->values()
        ->all();
}

    public function store(Request $request)
    {
        $arbre = $this->arbreCategories();
        $sousCategories = $arbre[$request->input('categorie')] ?? [];
        $attributs = $sousCategories[$request->input('sous_categorie')] ?? [];
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'marque' => 'nullable|string|max:255',
            'sku' => 'required|string|max:100|unique:products,sku',
            'categorie' => ['required', Rule::in(array_keys($arbre))],
            'sous_categorie' => [Rule::requiredIf(count($sousCategories) > 0), 'nullable', Rule::in(array_keys($sousCategories))],
            'attribut' => ['nullable', Rule::in($attributs)],
            'description' => 'nullable|string',
            'moq' => 'required|integer|min:1',
            'echantillon_autorise' => 'nullable|boolean',
            'prix_echantillon' => 'nullable|integer|min:0',
            'images' => 'required|array|min:1',
            'images.*' => 'image|max:5120',
            'video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/webm|max:51200',
            'variantes' => 'required|array|min:1',
            'variantes.*.nom' => 'required|string|max:100',
            'variantes.*.supplement' => 'nullable|integer|min:0',
            'variantes.*.stock' => 'required|integer|min:0',
            'prix_degressifs' => 'required|array|min:1',
            'prix_degressifs.*.min' => 'required|integer|min:1',
            'prix_degressifs.*.max' => 'nullable|integer|min:1',
            'prix_degressifs.*.prix' => 'required|integer|min:0',
        ], [
            'images.required' => 'Ajoutez au moins une image du produit.',
            'images.min' => 'Ajoutez au moins une image du produit.',
            'images.*.image' => 'Chaque fichier doit être une image.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 5 Mo.',
            'video.max' => 'La vidéo ne doit pas dépasser 50 Mo.',
            'variantes.required' => 'Ajoutez au moins une variante.',
            'variantes.min' => 'Ajoutez au moins une variante.',
            'prix_degressifs.required' => 'Ajoutez au moins un palier de prix.',
            'prix_degressifs.min' => 'Ajoutez au moins un palier de prix.',
        ]);

        $data['images'] = collect($request->file('images'))
            ->map(fn ($image) => $image->store('produits', 'public'))
            ->all();

        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('produits/videos', 'public');
        }

        $data['variantes'] = collect($data['variantes'])
            ->map(fn ($v) => [
                'nom' => $v['nom'],
                'supplement' => (int) ($v['supplement'] ?? 0),
                'stock' => (int) $v['stock'],
            ])
            ->values()
            ->all();

        $data['prix_degressifs'] = collect($data['prix_degressifs'])
            ->map(fn ($p) => [
                'min' => (int) $p['min'],
                'max' => isset($p['max']) ? (int) $p['max'] : null,
                'prix' => (int) $p['prix'],
            ])
            ->values()
            ->all();

        $data['echantillon_autorise'] = $request->boolean('echantillon_autorise');
        $data['statut'] = $request->input('action') === 'brouillon' ? 'brouillon' : 'moderation';

        Product::create($data);

        return redirect()
            ->route('vendeur.catalogue')
            ->with('success', 'Produit enregistré avec succès.');
    }

    public function edit(Request $request, Product $product)
{
    // Remplit le formulaire avec les données du produit
    if (! $request->session()->hasOldInput()) {
        $request->session()->now('_old_input', $product->only([
            'nom', 'marque', 'sku', 'categorie', 'sous_categorie', 'attribut',
            'description', 'moq', 'echantillon_autorise', 'prix_echantillon',
            'variantes', 'prix_degressifs',
        ]));
    }

    return $this->create()->with('product', $product);
}

public function update(Request $request, Product $product)
{
    $data = $request->validate([
        'nom' => 'required|string|max:255',
        'marque' => 'nullable|string|max:255',
        'sku' => 'required|string|max:100|unique:products,sku,' . $product->id,
        'categorie' => 'required|string|max:255',
        'sous_categorie' => 'nullable|string|max:255',
        'attribut' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'moq' => 'required|integer|min:1',
        'prix_echantillon' => 'nullable|integer|min:0',
        'images' => 'nullable|array',
        'images.*' => 'image|max:5120',
        'video' => 'nullable|file|mimetypes:video/mp4,video/quicktime,video/webm|max:51200',
        'variantes' => 'required|array|min:1',
        'variantes.*.nom' => 'required|string|max:100',
        'variantes.*.supplement' => 'nullable|integer|min:0',
        'variantes.*.stock' => 'required|integer|min:0',
        'prix_degressifs' => 'required|array|min:1',
        'prix_degressifs.*.min' => 'required|integer|min:1',
        'prix_degressifs.*.max' => 'nullable|integer|min:1',
        'prix_degressifs.*.prix' => 'required|integer|min:0',
    ]);

    // Les fichiers ne sont remplacés que si de nouveaux sont envoyés
    if ($request->hasFile('images')) {
        Storage::disk('public')->delete($product->images ?? []);
        $data['images'] = collect($request->file('images'))
            ->map(fn ($image) => $image->store('produits', 'public'))->all();
    }

    if ($request->hasFile('video')) {
        if ($product->video) {
            Storage::disk('public')->delete($product->video);
        }
        $data['video'] = $request->file('video')->store('produits/videos', 'public');
    }

    $data['variantes'] = array_values($data['variantes']);
    $data['prix_degressifs'] = array_values($data['prix_degressifs']);
    $data['echantillon_autorise'] = $request->boolean('echantillon_autorise');
    $data['statut'] = $request->input('action') === 'brouillon' ? 'brouillon' : 'moderation';

    $product->update($data);

    return redirect()->route('vendeur.catalogue')->with('success', 'Produit modifié avec succès.');
}
}

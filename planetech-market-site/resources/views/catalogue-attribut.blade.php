@php
    $label = $currentLabel
        ?? $attribute?->name
        ?? $childCategory?->name
        ?? 'Catalogue';

    $filterItems = ($siblingAttributes ?? collect())->isNotEmpty()
        ? $siblingAttributes
        : ($siblingCategories ?? collect());

    $matchingIds = collect($matchingChildren ?? [])->pluck('id')->all();
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $label }} · Planetech Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body>
    <div class="promo">
        Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
        <a href="{{ route('catalogue') }}">Profiter</a>
    </div>

    @include('partials.header')
    @include('partials.category-menu')

    <main class="container mt-4">
        <nav class="small text-muted mb-2">
            <a href="{{ route('catalogue') }}">Catalogue</a>
            › <a href="{{ route('catalogue', ['categorie' => $category->slug]) }}">{{ $category->name }}</a>
            › {{ $label }}
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h3 class="fw-bold mb-0">
                {{ $label }}
                <small class="text-muted fs-6">{{ $products->total() }} produit(s)</small>
            </h3>
            <a href="#categories" class="btn btn-or">
                <i class="bi bi-funnel"></i> Filtrer par catégorie
            </a>
        </div>

        @if($filterItems->isNotEmpty())
            <div class="mb-3">
                @foreach($filterItems as $item)
                    @php
                        $itemSlug = $item->slug ?? \Illuminate\Support\Str::slug($item->name);
                        $isCurrent = $attribute
                            ? ($item->id === $attribute->id)
                            : (in_array($item->id, $matchingIds, true) || (isset($childCategory) && $childCategory && $item->id === $childCategory->id));
                    @endphp
                    <a class="btn btn-sm {{ $isCurrent ? 'btn-or' : 'btn-out-or' }} me-1 mb-1"
                       href="{{ route('catalogue.attribute', [$category->slug, $itemSlug]) }}">
                        {{ $item->name }}
                    </a>
                @endforeach
            </div>
        @endif

        <div class="row g-3">
            @forelse($products as $produit)
                @php
                    $prix = collect($produit->prix_degressifs ?? [])->pluck('prix')->filter(fn ($v) => is_numeric($v));
                    $format = fn ($v) => number_format((float) $v, 0, ',', ' ');

                    $image = collect($produit->images ?? [])->first();
                    $image = is_array($image) ? ($image['path'] ?? $image['url'] ?? null) : $image;
                    if ($image && ! \Illuminate\Support\Str::startsWith($image, ['http://', 'https://'])) {
                        $image = asset('storage/' . ltrim($image, '/'));
                    }

                    $boutique = $produit->boutique_nom ?? 'Planetech Market';
                    $ville = $produit->ville ?? 'Cotonou';
                @endphp

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column h-100">
                        <a href="{{ url('/produit-' . $produit->id) }}">
                            <div class="ph overflow-hidden" style="background:#F4F0D6">
                                @if($image)
                                    <img src="{{ $image }}" alt="{{ $produit->nom }}" loading="lazy" class="w-100 h-100" style="object-fit:cover">
                                @else
                                    📦
                                @endif
                            </div>
                        </a>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="{{ url('/produit-' . $produit->id) }}" class="ttl">{{ $produit->nom }}</a>

                            <div class="price">
                                @if($prix->isEmpty())
                                    Prix sur demande
                                @else
                                    FCFA {{ $format($prix->min()) }}@if($prix->min() != $prix->max())–{{ $format($prix->max()) }}@endif
                                @endif
                            </div>

                            <div class="meta mb-2">MOQ : {{ $produit->moq ?? 1 }} pièce(s) · {{ $produit->ventes_count ?? 0 }} vendu(s)</div>
                            <a class="sup" href="{{ url('/boutique-v1') }}">
                                <i class="bi bi-shop"></i> {{ $boutique }}
                            </a>
                            <div class="meta mb-3">
                                <span class="vb vb-gris">Nouveau</span> · {{ $ville }}
                            </div>

                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="{{ route('panier') }}">
                                    <i class="bi bi-cart-plus"></i> Ajouter au panier
                                </a>
                                <a class="btn btn-mint btn-sm" href="{{ route('chat', ['produit' => $produit->id]) }}">
                                    <i class="bi bi-chat-dots"></i> Discuter avec le vendeur
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border">
                        Aucun produit trouvé pour <strong>{{ $label }}</strong>.
                        <a href="{{ route('catalogue', ['categorie' => $category->slug]) }}" class="ms-2">
                            Voir tous les produits de {{ $category->name }}
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </main>

    <footer class="mt-5 py-4">
        <div class="container small d-flex flex-wrap justify-content-between gap-3">
            <div>
                <b class="text-white">Planetech Market</b><br>
                Cotonou, Bénin
            </div>
            <div>
                <a href="{{ route('accueil') }}">Accueil</a><br>
                <a href="{{ route('catalogue') }}">Catalogue</a><br>
                <a href="{{ route('boutiques') }}">Boutiques vérifiées</a><br>
                <a href="{{ route('panier') }}">Panier</a>
            </div>
            <div>
                <a href="{{ route('connexion') }}">Connexion</a><br>
                <a href="{{ route('inscription') }}">Inscription gratuite</a>
            </div>
            <div>
                Votre argent est bloqué<br>
                jusqu'à la réception.
            </div>
        </div>
    </footer>
</body>
</html>
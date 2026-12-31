@php
    $currentCategory = $currentCategory ?? null;
    $pageTitle = $currentCategory?->name ?? 'Catalogue général';
    $activeSlug = $currentCategory?->slug ?? request('categorie');

    $cleanCategories = collect($categories ?? [])
        ->filter(fn ($cat) => filled($cat->name) && mb_strlen(trim($cat->name)) > 2)
        ->unique(fn ($cat) => \Illuminate\Support\Str::lower(trim($cat->slug ?: $cat->name)))
        ->values();

    $productsCollection = $products ?? collect();
    $totalProducts = method_exists($productsCollection, 'total')
        ? $productsCollection->total()
        : $productsCollection->count();

    $userIds = collect($productsCollection)->pluck('user_id')->filter()->unique();
    $boutiquesParUser = $userIds->isNotEmpty()
        ? \App\Models\Boutique::whereIn('user_id', $userIds)->get()->keyBy('user_id')
        : collect();
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $pageTitle }} · Planetech Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <style>
        .page-fluid {
            max-width: 1440px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 20px !important;
            padding-right: 20px !important;
        }
        @media (max-width: 767.98px) {
            .page-fluid {
                padding-left: 12px !important;
                padding-right: 12px !important;
            }
        }

        /* Grille produits : 2 (mobile) -> 3 (md) -> 4 (lg) -> 6 (xl/xxl) */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        @media (min-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (min-width: 992px) {
            .products-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (min-width: 1200px) {
            .products-grid {
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 12px;
            }
        }

        .cat-bar {
            display: flex;
            align-items: center;
            gap: .4rem;
            min-width: 0;
        }
        .cat-strip {
            display: flex;
            align-items: center;
            gap: .4rem;
            flex: 1 1 auto;
            min-width: 0;
            overflow-x: auto;
            white-space: nowrap;
            scroll-behavior: smooth;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding: .25rem 0;
            -webkit-overflow-scrolling: touch;
        }
        .cat-strip::-webkit-scrollbar {
            display: none;
        }
        .cat-strip .btn {
            flex: 0 0 auto;
        }
        .cat-nav-btn {
            flex: 0 0 auto;
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .ph-fallback {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            font-size: 2rem;
        }
    </style>
</head>
<body class="ptm-body">
    <div class="promo">
        Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
        <a href="{{ route('catalogue') }}">Profiter</a>
    </div>

    @include('partials.header')
    @include('partials.category-menu')

    <main class="container-fluid page-fluid mt-4">
        <nav class="small text-muted mb-2">
            <a href="{{ route('accueil') }}">Accueil</a>
            › <a href="{{ route('catalogue') }}">Catalogue</a>
            @if($currentCategory)
                › {{ $currentCategory->name }}
            @endif
        </nav>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h3 class="fw-bold mb-0">
                    {{ $pageTitle }}
                    <small class="text-muted fs-6">{{ $totalProducts }} produit(s)</small>
                </h3>
                @if(request('q'))
                    <div class="small text-muted mt-1">
                        Résultats pour « <strong>{{ request('q') }}</strong> »
                        · <a href="{{ $currentCategory ? route('catalogue.categorie', $currentCategory->slug) : route('catalogue') }}">Réinitialiser</a>
                    </div>
                @endif
            </div>
            <a href="#categories" class="btn btn-or btn-sm">
                <i class="bi bi-funnel"></i> Toutes les catégories
            </a>
        </div>

        @if($cleanCategories->isNotEmpty())
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-2 mb-3">
                <div class="cat-bar flex-grow-1">
                    <button type="button"
                            id="catPrev"
                            class="btn btn-sm btn-out-or cat-nav-btn"
                            aria-label="Défiler vers la gauche">
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <div class="cat-strip" id="catStrip">
                        <a class="btn btn-sm {{ !$currentCategory ? 'btn-or' : 'btn-out-or' }}"
                           href="{{ route('catalogue') }}">
                            Tout
                        </a>
                        @foreach($cleanCategories as $cat)
                            @php
                                $catSlug = $cat->slug ?: \Illuminate\Support\Str::slug($cat->name);
                                $isActive = $activeSlug && $activeSlug === $catSlug;
                            @endphp
                            <a class="btn btn-sm {{ $isActive ? 'btn-or' : 'btn-out-or' }}"
                               href="{{ route('catalogue.categorie', $catSlug) }}">
                                {{ $cat->name }}
                            </a>
                        @endforeach
                    </div>

                    <button type="button"
                            id="catNext"
                            class="btn btn-sm btn-out-or cat-nav-btn"
                            aria-label="Défiler vers la droite">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>

                <select class="form-select form-select-sm" style="max-width: 240px;"
                        aria-label="Choisir une catégorie"
                        onchange="if (this.value) window.location.href = this.value;">
                    <option value="{{ route('catalogue') }}" {{ !$currentCategory ? 'selected' : '' }}>
                        Plus de catégories…
                    </option>
                    @foreach($cleanCategories as $cat)
                        @php
                            $catSlug = $cat->slug ?: \Illuminate\Support\Str::slug($cat->name);
                            $url = route('catalogue.categorie', $catSlug);
                        @endphp
                        <option value="{{ $url }}" {{ $activeSlug === $catSlug ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        @if($productsCollection->isNotEmpty())
            <div class="products-grid">
                @foreach($productsCollection as $produit)
                    @php
                        $prix = collect($produit->prix_degressifs ?? [])->pluck('prix')->filter(fn ($v) => is_numeric($v));
                        $format = fn ($v) => number_format((float) $v, 0, ',', ' ');

                        $image = \App\Models\Boutique::image($produit);

                        $boutiqueModel = $produit->boutique ?? $boutiquesParUser->get($produit->user_id);

                        $boutiqueNom = $boutiqueModel?->nom
                            ?? $boutiqueModel?->nom_boutique
                            ?? $boutiqueModel?->raison_sociale
                            ?? $produit->boutique_nom
                            ?? ('Boutique #' . ($boutiqueModel?->id ?? $produit->user_id));

                        $lienBoutique = ($boutiqueModel && $boutiqueModel->statut === 'actif')
                            ? route('boutique', $boutiqueModel)
                            : route('boutiques');

                        $ville = $boutiqueModel?->commune ?? $produit->ville ?? 'Cotonou';
                    @endphp

                    <div class="card-p d-flex flex-column h-100 min-w-0">
                        <a href="{{ url('/produit-' . $produit->id) }}">
                            <div class="ph overflow-hidden" style="background:#E6EEFB">
                                @if($image)
                                    <img src="{{ $image }}" alt="{{ $produit->nom }}" loading="lazy" class="w-100 h-100" style="object-fit:cover">
                                @else
                                    <span class="ph-fallback">📦</span>
                                @endif
                            </div>
                        </a>

                        <div class="p-3 d-flex flex-column flex-grow-1 min-w-0">
                            <a href="{{ url('/produit-' . $produit->id) }}" class="ttl text-truncate">{{ $produit->nom }}</a>

                            @if($produit->marque)
                                <div class="meta text-truncate">{{ $produit->marque }}</div>
                            @endif

                            <div class="price">
                                @if($prix->isNotEmpty())
                                    FCFA {{ $format($prix->min()) }}@if($prix->min() != $prix->max())–{{ $format($prix->max()) }}@endif
                                @elseif($produit->prix_echantillon)
                                    FCFA {{ $format($produit->prix_echantillon) }} <small>(échantillon)</small>
                                @else
                                    Prix sur demande
                                @endif
                            </div>

                            <div class="meta mb-2">MOQ : {{ $produit->moq ?? 1 }} pièce(s) · {{ $produit->ventes_count ?? 0 }} vendu(s)</div>
                            <a class="sup text-truncate" href="{{ $lienBoutique }}">
                                <i class="bi bi-shop"></i> {{ $boutiqueNom }}
                            </a>
                            <div class="meta mb-3">
                                <span class="vb vb-gris">Nouveau</span> · {{ $ville }}
                            </div>

                            <div class="mt-auto d-grid gap-2">
                                <form method="POST" action="{{ route('panier.ajouter', $produit->id) }}" class="d-grid">
                                    @csrf
                                    <button type="submit" class="btn btn-out-or btn-sm">
                                        <i class="bi bi-cart-plus"></i> Ajouter au panier
                                    </button>
                                </form>
                                <a class="btn btn-mint btn-sm" href="{{ route('chat', ['produit' => $produit->id]) }}">
                                    <i class="bi bi-chat-dots"></i> Discuter avec le vendeur
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="alert alert-light border text-center py-5">
                <i class="bi bi-box-seam fs-1 text-muted"></i>
                <h5 class="fw-bold mt-3">Aucun produit disponible</h5>
                <p class="text-muted mb-3">
                    Aucun produit ne correspond à votre sélection pour le moment.
                </p>
                @if($currentCategory || request('q'))
                    <a href="{{ route('catalogue') }}" class="btn btn-out-or btn-sm">
                        Voir tout le catalogue
                    </a>
                @endif
            </div>
        @endif

        @if(method_exists($productsCollection, 'links'))
            <div class="mt-4 d-flex justify-content-center">
                {{ $productsCollection->links() }}
            </div>
        @endif
    </main>

    @include('partials.footer')

    <script>
        (() => {
            const strip = document.getElementById('catStrip');
            const prev = document.getElementById('catPrev');
            const next = document.getElementById('catNext');
            if (!strip) return;

            const syncButtons = () => {
                const maxScroll = strip.scrollWidth - strip.clientWidth;
                if (prev) prev.disabled = strip.scrollLeft <= 2;
                if (next) next.disabled = maxScroll <= 2 || strip.scrollLeft >= maxScroll - 2;
            };

            prev?.addEventListener('click', () => {
                strip.scrollBy({ left: -260, behavior: 'smooth' });
            });

            next?.addEventListener('click', () => {
                strip.scrollBy({ left: 260, behavior: 'smooth' });
            });

            strip.addEventListener('scroll', syncButtons, { passive: true });
            window.addEventListener('resize', syncButtons);
            syncButtons();
        })();
    </script>
</body>
</html>
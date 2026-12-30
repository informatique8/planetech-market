<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $boutique->nom }} · Planetech Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <style>
        .page-fluid {
            max-width: 1720px;
            margin-left: auto;
            margin-right: auto;
        }

        .ptm-body .page-fluid.container-fluid {
            max-width: 1720px;
            margin-left: auto;
            margin-right: auto;
            padding-left: 16px !important;
            padding-right: 16px !important;
            margin-top: 28px !important;
            margin-bottom: 48px !important;
        }

        @media (min-width: 768px) {
            .ptm-body .page-fluid.container-fluid {
                padding-left: 28px !important;
                padding-right: 28px !important;
                margin-top: 32px !important;
                margin-bottom: 56px !important;
            }
        }

        @media (min-width: 1400px) {
            .ptm-body .page-fluid.container-fluid {
                padding-left: 44px !important;
                padding-right: 44px !important;
            }
        }

        .boutique-bloc {
            padding: 20px 22px;
            margin-bottom: 24px !important;
        }

        .section-spacing {
            margin-top: 32px;
            margin-bottom: 20px;
        }

        /* Grille produits : 2 (mobile) -> 3 (md) -> 4 (lg) -> 6 (xxl / desktop large) */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 40px;
        }

        @media (min-width: 768px) {
            .products-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 18px;
            }
        }

        @media (min-width: 992px) {
            .products-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 20px;
            }
        }

        @media (min-width: 1200px) {
            .products-grid {
                grid-template-columns: repeat(6, minmax(0, 1fr));
                gap: 20px;
            }
        }

        .card-p .card-body-p {
            padding: 16px !important;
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

    <main class="container-fluid page-fluid">
        @if (session('avis_ok'))
            <div class="alert alert-success mb-4">{{ session('avis_ok') }}</div>
        @endif

        <div class="hc boutique-bloc d-flex gap-4 flex-wrap align-items-center">
            <img src="{{ \App\Models\Boutique::fichier($boutique->logo) }}" alt="{{ $boutique->nom }}" class="rounded-circle"
                 style="width:72px;height:72px;object-fit:cover">
            <div class="flex-grow-1 min-w-0">
                <h3 class="fw-bold mb-1">{{ $boutique->nom }} <span class="vb vb-bleu">Vérifié</span></h3>
                <div class="meta">
                    <i class="bi bi-geo-alt"></i> {{ $boutique->commune }}
                    @if ($boutique->categories()) · {{ $boutique->categories() }} @endif
                    · @include('partials.etoiles', ['b' => $boutique]) · {{ $boutique->anciennete() }}
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="button" class="btn btn-or" onclick="document.getElementById('fenetreAvis').showModal()">
                    <i class="bi bi-star"></i> Laisser un avis
                </button>

                <a href="{{ route('boutiques') }}" class="btn btn-out-or">
                    <i class="bi bi-arrow-left"></i> Toutes les boutiques
                </a>
            </div>
        </div>

        <div class="hc boutique-bloc" style="height:auto">
            <div class="meta mb-2"><i class="bi bi-shop-window"></i> <b>Adresse :</b> {{ $boutique->adresse }}</div>
            <div class="meta mb-1"><i class="bi bi-signpost-2"></i> <b>Repère :</b> {{ $boutique->repere }}</div>
            @if ($boutique->presentation)
                <p class="mb-0 mt-3" style="white-space:pre-line">{{ $boutique->presentation }}</p>
            @endif
        </div>

        <h4 class="fw-bold section-spacing">Produits de la boutique</h4>

        <div class="products-grid">
            @forelse ($boutique->produits as $produit)
                @php
                    $prix = collect($produit->prix_degressifs ?? [])->pluck('prix')->filter(fn ($v) => is_numeric($v));
                    $format = fn ($v) => number_format((float) $v, 0, ',', ' ');
                    $image = \App\Models\Boutique::image($produit);
                    $lien = url('/produit-' . $produit->id);
                @endphp

                <div class="card-p d-flex flex-column h-100 min-w-0">
                    <a href="{{ $lien }}">
                        <div class="ph overflow-hidden" style="background:#E6EEFB">
                            @if ($image)
                                <img src="{{ $image }}" alt="{{ $produit->nom }}" loading="lazy" class="w-100 h-100" style="object-fit:cover">
                            @else
                                📦
                            @endif
                        </div>
                    </a>
                    <div class="card-body-p d-flex flex-column flex-grow-1 min-w-0">
                        <a href="{{ $lien }}" class="ttl text-truncate mb-1">{{ $produit->nom }}</a>
                        <div class="price mb-1">
                            @if ($prix->isEmpty())
                                Prix sur demande
                            @else
                                FCFA {{ $format($prix->min()) }}@if ($prix->min() != $prix->max())–{{ $format($prix->max()) }}@endif
                            @endif
                        </div>
                        <div class="meta mb-2">MOQ : {{ $produit->moq ?? 1 }} pièce(s) · {{ $produit->ventes_count ?? 0 }} vendu(s)</div>
                        <span class="sup text-truncate mb-1"><i class="bi bi-shop"></i> {{ $boutique->nom }}</span>
                        <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · {{ $boutique->commune }}</div>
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
            @empty
                <p class="text-muted">Cette boutique n'a pas encore de produit publié.</p>
            @endforelse
        </div>

        <div class="mt-5">
            @include('partials.avis')
        </div>
    </main>

    @include('partials.footer')
</body>
</html>
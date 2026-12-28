<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Accueil · Planetech Market</title>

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

    <header class="topbar">
        <div class="container">
            <div class="d-flex align-items-center gap-3 py-3 flex-wrap">
                <a class="logo" href="{{ route('accueil') }}">
                    Planetech<span>Market</span>
                </a>

                <div class="flex-grow-1"></div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small d-none d-lg-block lh-1">
                        Livrer à<br>
                        <b>🇧🇯 BJ</b>
                    </span>

                    <span class="small d-none d-lg-block">Français-XOF</span>

                    <a href="{{ url('/chat-v1') }}" class="hicon">
                        <i class="bi bi-chat-dots"></i>Messages
                    </a>

                    <a href="{{ route('panier') }}" class="hicon">
                        <i class="bi bi-cart3"></i>Panier
                    </a>

                    <a href="{{ route('connexion') }}" class="hicon">
                        <i class="bi bi-person-circle"></i>Connexion
                    </a>

                    <a href="{{ route('inscription') }}" class="btn btn-or">
                        <i class="bi bi-person-plus-fill"></i> Créer un compte
                    </a>
                </div>
            </div>

            <nav class="nav2 d-flex gap-4 pb-1">
                <a href="#categories">
                    <i class="bi bi-list"></i> Toutes les catégories
                </a>

                <a href="{{ route('boutiques') }}">Boutiques vérifiées</a>
                <a href="{{ route('catalogue') }}">Catalogue</a>

                <span class="ms-auto d-none d-md-flex gap-4">
                    <a href="#">À propos</a>
                    <a href="#">Centre d'aide</a>
                </span>
            </nav>
        </div>
    </header>

    @include('partials.category-menu')

    <section class="hero-bg">
        <div class="container text-center">
            <div class="tabs-s">
                <a class="on" href="{{ route('catalogue') }}">Produits</a>
                <a href="{{ route('boutiques') }}">Boutiques</a>
                <a href="{{ route('catalogue') }}">Bénin</a>
            </div>

            <form class="bigsearch text-start" action="{{ route('catalogue') }}" method="GET">
                <input type="text" name="q" placeholder="Caméra solaire 4G…">

                <div class="d-flex align-items-center flex-wrap gap-2">
                    <label class="chip">
                        <i class="bi bi-camera"></i> Recherche par image
                        <input type="file" accept="image/*" hidden>
                    </label>

                    <span class="text-muted">|</span>

                    <label class="chip">
                        <i class="bi bi-file-earmark-text"></i> Recherche par fichier
                        <input type="file" hidden>
                    </label>

                    <button class="btn btn-or ms-auto px-4" type="submit">
                        <i class="bi bi-search"></i> Rechercher
                    </button>
                </div>
            </form>

            <h3 class="fw-bold mt-4">
                Connectez-vous avec
                <span class="text-success">34K+</span>
                boutiques
                <span style="color:var(--bl)">
                    <i class="bi bi-patch-check-fill"></i> vérifiées
                </span>
            </h3>
        </div>
    </section>

    <main class="container">
        <div class="box mb-3">
            <div class="strip">
                <div>
                    <i class="bi bi-patch-check-fill"></i>
                    <p class="mb-0">
                        <b>Boutique vérifiée</b>
                        <span>Identité, RCCM et IFU contrôlés par Planetech.</span>
                    </p>
                </div>

                <div>
                    <i class="bi bi-shield-lock-fill"></i>
                    <p class="mb-0">
                        <b>Paiement protégé</b>
                        <span>Votre argent est bloqué jusqu'à la réception.</span>
                    </p>
                </div>

                <div>
                    <i class="bi bi-graph-down-arrow"></i>
                    <p class="mb-0">
                        <b>Prix direct vendeur</b>
                        <span>Des prix dégressifs dès le minimum de commande.</span>
                    </p>
                </div>
            </div>
        </div>

        @php
            $sidebarCategories = ($menuCategories ?? collect())->take(6);
            $featuredCategories = ($menuCategories ?? collect())->take(3);
            $bgColors = ['#E2F3EA', '#E6EEFB', '#FFF3E6'];
        @endphp

        <div class="row g-3">
            <div class="col-lg-3">
                <div class="hc scrl">
                    <h6>Catégories pour vous</h6>

                    @forelse($sidebarCategories as $index => $cat)
                        <a class="cr" href="#cp{{ $index }}">
                            <span class="d-flex align-items-center gap-3">
                                <span class="ic">
                                    @if($cat->image_url)
                                        <img src="{{ $cat->image_url }}"
                                             alt="{{ $cat->name }}"
                                             class="rounded-circle object-fit-cover"
                                             style="width: 22px; height: 22px;">
                                    @else
                                        <i class="bi bi-grid"></i>
                                    @endif
                                </span>
                                <span class="text-truncate">{{ $cat->name }}</span>
                            </span>
                            <i class="bi bi-chevron-right text-muted"></i>
                        </a>
                    @empty
                        <div class="small text-muted py-2">Aucune catégorie disponible.</div>
                    @endforelse

                    <a href="#categories" class="btn btn-sm btn-out-or w-100 mt-2">
                        Tout voir
                    </a>
                </div>
            </div>

            <div class="col-md-4 col-lg-2">
                <div class="hc">
                    <h6>Historique de navigation</h6>
                    <a class="ft position-relative" style="background:#E7E9F7;height:210px" href="{{ url('/produit-7') }}">📱</a>
                </div>
            </div>

            @foreach($featuredCategories->take(2) as $i => $featCat)
                @php
                    $bg = $bgColors[$i % count($bgColors)];
                    $firstAttr = optional($featCat->visualAttributes)->first();
                    $firstChild = $featCat->children->first() ?? $featCat->childrenRecursive->first();
                    $cardTitle = $firstAttr?->name ?? $firstChild?->name ?? $featCat->name;
                    $cardImage = $firstAttr?->image_url ?? $firstChild?->image_url ?? $featCat->image_url;
                    $cardHref = $firstAttr
                        ? route('catalogue.attribute', [$featCat->slug, $firstAttr->slug])
                        : '#cp' . $i;
                @endphp
                <div class="col-md-4 col-lg-2">
                    <div class="hc">
                        <h6>Recherches fréquentes</h6>
                        <div class="small text-muted mb-2 text-truncate">{{ $cardTitle }}</div>
                        <a class="ft" style="background:{{ $bg }}" href="{{ $cardHref }}">
                            @if($cardImage)
                                <img src="{{ $cardImage }}" alt="{{ $cardTitle }}" class="w-100 h-100 object-fit-cover rounded">
                            @else
                                📹
                            @endif
                        </a>
                    </div>
                </div>
            @endforeach

            <div class="col-lg-3">
                <div class="banner">
                    <div>
                        <small>Sélection pour votre activité</small>
                        <h4 class="fw-bold mt-1">Produits de qualité, boutiques vérifiées</h4>
                    </div>

                    <div class="d-flex align-items-center gap-2 fs-1">
                        @forelse($featuredCategories as $featCat)
                            @if($featCat->image_url)
                                <img src="{{ $featCat->image_url }}"
                                     alt="{{ $featCat->name }}"
                                     class="rounded object-fit-cover"
                                     style="width: 44px; height: 44px;">
                            @endif
                        @empty
                            🔆🧊🧵
                        @endforelse
                    </div>

                    <a href="{{ route('catalogue') }}" class="btn btn-light fw-bold align-self-start">
                        Voir plus
                    </a>
                </div>
            </div>
        </div>

        @php
            $produits = \App\Models\Product::orderBy('id')->take(50)->get();

            // Valeurs provisoires : il n'y a pas encore de table des boutiques
            $boutique = 'Planetech Market';
            $ville = 'Cotonou';
        @endphp

        <h3 class="sec">
            Catalogue général
            <small class="text-muted fs-6">les 50 premiers produits</small>
        </h3>

        <div class="row g-3">
            @forelse ($produits as $produit)
                @php
                    $prix = collect($produit->prix_degressifs ?? [])->pluck('prix')->filter(fn ($v) => is_numeric($v));
                    $format = fn ($v) => number_format((float) $v, 0, ',', ' ');

                    $image = collect($produit->images ?? [])->first();
                    $image = is_array($image) ? ($image['path'] ?? $image['url'] ?? null) : $image;

                    if ($image && ! \Illuminate\Support\Str::startsWith($image, ['http://', 'https://'])) {
                        $image = asset('storage/' . ltrim($image, '/'));
                    }
                @endphp

                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column h-100">
                        <a href="{{ url('/produit-' . $produit->id) }}">
                            <div class="ph overflow-hidden" style="background:#E2F3EA">
                                @if ($image)
                                    <img src="{{ $image }}" alt="{{ $produit->nom }}" loading="lazy"
                                         class="w-100 h-100" style="object-fit:cover">
                                @else
                                    📦
                                @endif
                            </div>
                        </a>

                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="{{ url('/produit-' . $produit->id) }}" class="ttl">{{ $produit->nom }}</a>

                            <div class="price">
                                @if ($prix->isEmpty())
                                    Prix sur demande
                                @else
                                    FCFA {{ $format($prix->min()) }}@if ($prix->min() != $prix->max())–{{ $format($prix->max()) }}@endif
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
                                <a class="btn btn-mint btn-sm" href="{{ url('/chat-v1') }}">
                                    <i class="bi bi-chat-dots"></i> Discuter avec le vendeur
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Aucun produit pour le moment.</p>
            @endforelse
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('catalogue') }}" class="btn btn-or btn-lg px-5">
                Voir tout le catalogue
            </a>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <h3 class="sec">Boutiques vérifiées</h3>
            <a href="{{ route('boutiques') }}" class="btn btn-out-or">Voir toutes les boutiques</a>
        </div>

        <div class="row g-3">
            <div class="col-md-6 col-lg-4">
                <div class="hc">
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <span class="avatar" style="width:56px;height:56px;font-size:1.8rem">🏬</span>
                        <div>
                            <b>SolarTech Cotonou</b><br>
                            <span class="vb vb-or">Confiance</span>
                        </div>
                    </div>

                    <div class="meta mb-1">
                        <i class="bi bi-geo-alt"></i> Cotonou, Cadjèhoun · BJ
                    </div>
                    <div class="meta mb-1">★ 4.8 · 6 ans sur Planetech</div>
                    <div class="meta mb-3">Solaire, caméras, onduleurs · 6 produits</div>

                    <div class="d-flex gap-2 mb-3">
                        <span class="st flex-fill py-2" style="background:#E2F3EA;font-size:1.8rem">📹</span>
                        <span class="st flex-fill py-2" style="background:#E2F3EA;font-size:1.8rem">🔆</span>
                        <span class="st flex-fill py-2" style="background:#E2F3EA;font-size:1.8rem">📷</span>
                    </div>

                    <a class="btn btn-or w-100" href="{{ url('/boutique-v1') }}">
                        <i class="bi bi-shop"></i> Visiter la boutique
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="hc">
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <span class="avatar" style="width:56px;height:56px;font-size:1.8rem">🏬</span>
                        <div>
                            <b>Maison Calavi Électro</b><br>
                            <span class="vb vb-bleu">Vérifié</span>
                        </div>
                    </div>

                    <div class="meta mb-1">
                        <i class="bi bi-geo-alt"></i> Abomey-Calavi, Godomey · BJ
                    </div>
                    <div class="meta mb-1">★ 4.5 · 5 ans sur Planetech</div>
                    <div class="meta mb-3">Électroménager et téléphonie · 12 produits</div>

                    <div class="d-flex gap-2 mb-3">
                        <span class="st flex-fill py-2" style="background:#E6EEFB;font-size:1.8rem">🧊</span>
                        <span class="st flex-fill py-2" style="background:#E6EEFB;font-size:1.8rem">🌀</span>
                        <span class="st flex-fill py-2" style="background:#E7E9F7;font-size:1.8rem">📱</span>
                    </div>

                    <a class="btn btn-or w-100" href="{{ url('/boutique-v2') }}">
                        <i class="bi bi-shop"></i> Visiter la boutique
                    </a>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="hc">
                    <div class="d-flex gap-3 align-items-center mb-3">
                        <span class="avatar" style="width:56px;height:56px;font-size:1.8rem">🏬</span>
                        <div>
                            <b>BâtiPlus Porto-Novo</b><br>
                            <span class="vb vb-bleu">Vérifié</span>
                        </div>
                    </div>

                    <div class="meta mb-1">
                        <i class="bi bi-geo-alt"></i> Porto-Novo, Ouando · BJ
                    </div>
                    <div class="meta mb-1">★ 4.2 · 4 ans sur Planetech</div>
                    <div class="meta mb-3">Ciment, fer à béton, tôles · 9 produits</div>

                    <div class="d-flex gap-2 mb-3">
                        <span class="st flex-fill py-2" style="background:#F3EBDD;font-size:1.8rem">🧱</span>
                        <span class="st flex-fill py-2" style="background:#F3EBDD;font-size:1.8rem">🔩</span>
                        <span class="st flex-fill py-2" style="background:#F3EBDD;font-size:1.8rem">🏠</span>
                    </div>

                    <a class="btn btn-or w-100" href="{{ url('/boutique-v3') }}">
                        <i class="bi bi-shop"></i> Visiter la boutique
                    </a>
                </div>
            </div>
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
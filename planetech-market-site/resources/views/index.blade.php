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

    <style>
        .page-fluid {
            max-width: 1720px;
            margin: 0 auto;
        }

        /* Grille produits : 2 (mobile) -> 3 (md) -> 4 (lg/xl) -> 6 (xxl) */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        @media (min-width: 768px) {
            .products-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 992px) {
            .products-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        @media (min-width: 1200px) {
            .products-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 14px; }
        }

        /* Carrousel des 3 colonnes du milieu (jusqu'à 20 cartes) */
        .mid-carousel-wrap {
            position: relative;
            min-width: 0;
        }
        .mid-carousel-track {
            display: flex;
            gap: 12px;
            overflow-x: auto;
            scroll-behavior: smooth;
            scrollbar-width: none;
            padding: 2px;
        }
        .mid-carousel-track::-webkit-scrollbar {
            display: none;
        }
        .mid-carousel-item {
            flex: 0 0 100%;
            min-width: 0;
        }
        @media (min-width: 768px) {
            .mid-carousel-item { flex: 0 0 calc((100% - 12px) / 2); }
        }
        @media (min-width: 992px) {
            .mid-carousel-item { flex: 0 0 calc((100% - 24px) / 3); }
        }

        .mid-nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 5;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 1px solid #dee2e6;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .14);
            display: grid;
            place-items: center;
        }
        .mid-nav-prev { left: 6px; }
        .mid-nav-next { right: 6px; }
    </style>
</head>

<body>
    <div class="promo">
        Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
        <a href="{{ route('catalogue') }}">Profiter</a>
    </div>

    @include('partials.header')
    @include('partials.category-menu')

    <section class="hero-bg">
        <div class="container-fluid page-fluid px-2 px-md-3 px-xxl-4 text-center">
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

    <main class="container-fluid page-fluid px-2 px-md-3 px-xxl-4">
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
            $bgColors = ['#E7E9F7', '#E2F3EA', '#E6EEFB', '#FFF3E6'];

            $publies = fn () => \App\Models\Product::where('statut', '!=', 'brouillon');

            // 1) Historique de navigation
            $ids = array_filter(explode(',', (string) request()->cookie('historique')));
            $vus = $publies()->whereIn('id', $ids)->get()
                ->sortBy(fn ($p) => array_search($p->id, $ids))->take(5);

            $midItems = collect();
            foreach ($vus as $p) {
                $midItems->push([
                    'label' => 'Historique de navigation',
                    'titre' => $p->nom,
                    'produit' => $p,
                    'lien' => url('/produit-' . $p->id),
                ]);
            }

            // 2) Recherches fréquentes (jusqu'à 20 au total)
            $termes = \Illuminate\Support\Facades\DB::table('recherches')
                ->orderByDesc('total')->take(30)->pluck('terme');

            foreach ($termes as $terme) {
                if ($midItems->count() >= 20) break;
                $p = $publies()->where('nom', 'like', "%{$terme}%")->first();
                if ($p && !$midItems->contains(fn ($row) => $row['produit']->id === $p->id)) {
                    $midItems->push([
                        'label' => 'Recherches fréquentes',
                        'titre' => $terme,
                        'produit' => $p,
                        'lien' => route('catalogue', ['q' => $terme]),
                    ]);
                }
            }

            // 3) Complément avec les produits récents pour atteindre max 20
            foreach ($publies()->latest()->take(25)->get() as $p) {
                if ($midItems->count() >= 20) break;
                if ($midItems->contains(fn ($row) => $row['produit']->id === $p->id)) continue;
                $midItems->push([
                    'label' => 'Recherches fréquentes',
                    'titre' => $p->nom,
                    'produit' => $p,
                    'lien' => url('/produit-' . $p->id),
                ]);
            }
            $midItems = $midItems->take(20)->values();
        @endphp

        <div class="row g-3">
            <div class="col-lg-3 col-xxl-2">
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

            <div class="col-lg-6 col-xxl-8 mid-carousel-wrap">
                <button type="button" class="mid-nav-btn mid-nav-prev" id="midPrev" aria-label="Précédent">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="mid-carousel-track" id="midTrack">
                    @foreach($midItems as $i => $item)
                        @php $img = \App\Models\Boutique::image($item['produit']); @endphp
                        <div class="mid-carousel-item">
                            <div class="hc h-100">
                                <h6>{{ $item['label'] }}</h6>
                                <div class="small text-muted mb-2 text-truncate">{{ $item['titre'] }}</div>
                                <a class="ft" style="background:{{ $bgColors[$i % count($bgColors)] }};height:210px" href="{{ $item['lien'] }}">
                                    @if($img)
                                        <img src="{{ $img }}" alt="{{ $item['titre'] }}" class="w-100 h-100 object-fit-cover rounded">
                                    @else
                                        📦
                                    @endif
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="mid-nav-btn mid-nav-next" id="midNext" aria-label="Suivant">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <div class="col-lg-3 col-xxl-2">
                <div class="banner h-100">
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
            $produits = \App\Models\Product::with('boutique')->orderBy('id')->take(50)->get();
        @endphp

        <h3 class="sec">
            Catalogue général
            <small class="text-muted fs-6">les 50 premiers produits</small>
        </h3>

        <div class="products-grid">
            @forelse ($produits as $produit)
                @php
                    $prix = collect($produit->prix_degressifs ?? [])->pluck('prix')->filter(fn ($v) => is_numeric($v));
                    $format = fn ($v) => number_format((float) $v, 0, ',', ' ');
                    $image = \App\Models\Boutique::image($produit);
                @endphp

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
                        <a class="sup" href="{{ $produit->boutique ? route('boutique', $produit->boutique) : route('boutiques') }}">
                            <i class="bi bi-shop"></i> {{ $produit->boutique?->nom ?? 'Planetech Market' }}
                        </a>
                        <div class="meta mb-3">
                            <span class="vb vb-gris">Nouveau</span> · {{ $produit->boutique?->commune ?? 'Cotonou' }}
                        </div>

                        <div class="mt-auto d-grid gap-2">
                            <form method="POST" action="{{ route('panier.ajouter', $produit->id) }}" class="d-grid">
    @csrf
    <button type="submit" class="btn btn-out-or btn-sm">
        <i class="bi bi-cart-plus"></i> Ajouter au panier
    </button>
</form>
                            <a class="btn btn-mint btn-sm" href="{{ url('/chat-v1') }}">
                                <i class="bi bi-chat-dots"></i> Discuter avec le vendeur
                            </a>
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

        @php
            $boutiques = \App\Models\Boutique::with(['user', 'produits'])
                ->where('statut', 'actif')->latest()->take(3)->get();
        @endphp

        <div class="row g-3">
            @forelse ($boutiques as $b)
                @include('partials.boutique-carte')
            @empty
                <p class="text-muted">Aucune boutique vérifiée pour le moment.</p>
            @endforelse
        </div>
    </main>

    <footer class="mt-5 py-4">
        <div class="container-fluid page-fluid px-2 px-md-3 px-xxl-4 small d-flex flex-wrap justify-content-between gap-3">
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

    <script>
        (() => {
            const track = document.getElementById('midTrack');
            const wrap = track ? track.closest('.mid-carousel-wrap') : null;
            const prev = document.getElementById('midPrev');
            const next = document.getElementById('midNext');
            if (!track) return;

            const AUTO_DELAY = 3500;
            const PAUSE_AFTER_USER = 6000;

            let timer = null;
            let resumeTimer = null;
            let paused = false;

            const step = () => {
                const card = track.querySelector('.mid-carousel-item');
                if (!card) return 300;
                const gap = parseFloat(getComputedStyle(track).gap) || 12;
                return card.getBoundingClientRect().width + gap;
            };

            const advance = (dir = 1) => {
                const maxScroll = track.scrollWidth - track.clientWidth;
                if (maxScroll <= 2) return;

                if (dir > 0 && track.scrollLeft >= maxScroll - 4) {
                    track.scrollTo({ left: 0, behavior: 'smooth' });
                } else if (dir < 0 && track.scrollLeft <= 4) {
                    track.scrollTo({ left: maxScroll, behavior: 'smooth' });
                } else {
                    track.scrollBy({ left: dir * step(), behavior: 'smooth' });
                }
            };

            const stopAuto = () => {
                if (timer) {
                    clearInterval(timer);
                    timer = null;
                }
            };

            const startAuto = () => {
                stopAuto();
                if (paused || document.hidden) return;
                timer = setInterval(() => advance(1), AUTO_DELAY);
            };

            const pauseTemporarily = () => {
                stopAuto();
                if (resumeTimer) clearTimeout(resumeTimer);
                resumeTimer = setTimeout(() => {
                    if (!paused) startAuto();
                }, PAUSE_AFTER_USER);
            };

            prev?.addEventListener('click', () => {
                advance(-1);
                pauseTemporarily();
            });

            next?.addEventListener('click', () => {
                advance(1);
                pauseTemporarily();
            });

            (wrap || track).addEventListener('mouseenter', () => {
                paused = true;
                stopAuto();
            });

            (wrap || track).addEventListener('mouseleave', () => {
                paused = false;
                startAuto();
            });

            track.addEventListener('pointerdown', pauseTemporarily, { passive: true });
            track.addEventListener('wheel', pauseTemporarily, { passive: true });

            document.addEventListener('visibilitychange', () => {
                if (document.hidden) stopAuto();
                else startAuto();
            });

            startAuto();
        })();
    </script>
</body>
</html>
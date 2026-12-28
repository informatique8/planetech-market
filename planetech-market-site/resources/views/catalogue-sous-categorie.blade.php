```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>{{ $subcategory->name }} · Planetech Market</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>

    {{-- Bannière promotionnelle --}}
    <div class="promo">
        Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
        <a href="{{ route('catalogue') }}">Profiter</a>
    </div>

    {{-- En-tête --}}
    <header class="topbar">
        <div class="container">

            <div class="d-flex align-items-center gap-3 py-3 flex-wrap">

                <a class="logo" href="{{ route('accueil') }}">
                    Planetech<span>Market</span>
                </a>

                <form class="sbox" action="{{ route('catalogue') }}" method="GET">
                    <div class="input-group">

                        <input
                            name="q"
                            class="form-control"
                            placeholder="Rechercher un produit, une marque, un SKU"
                        >

                        <label class="btn btn-outline-secondary mb-0" title="Recherche par image">
                            <i class="bi bi-camera"></i>
                            <input type="file" accept="image/*" hidden>
                        </label>

                        <label class="btn btn-outline-secondary mb-0" title="Recherche par fichier">
                            <i class="bi bi-file-earmark-text"></i>
                            <input type="file" hidden>
                        </label>

                        <button class="btn btn-or">
                            <i class="bi bi-search"></i> Rechercher
                        </button>

                    </div>
                </form>

                <div class="d-flex align-items-center gap-3">

                    <span class="small d-none d-lg-block lh-1">
                        Livrer à<br><b>🇧🇯 BJ</b>
                    </span>

                    <span class="small d-none d-lg-block">
                        Français-XOF
                    </span>

                    <a href="/chat-v1" class="hicon">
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

            {{-- Navigation --}}
            <nav class="nav2 d-flex gap-4 pb-1">

                <a href="#categories">
                    <i class="bi bi-list"></i> Toutes les catégories
                </a>

                <a href="{{ route('boutiques') }}">
                    Boutiques vérifiées
                </a>

                <a href="{{ route('catalogue') }}">
                    Catalogue
                </a>

                <span class="ms-auto d-none d-md-flex gap-4">
                    <a href="#">À propos</a>
                    <a href="#">Centre d'aide</a>
                </span>

            </nav>

        </div>
    </header>

    {{-- Menu des catégories --}}
    @include('partials.category-menu')


    {{-- Contenu dynamique de la sous-catégorie --}}
    <main class="container mt-4">

        {{-- Fil d'Ariane --}}
        <div class="mb-3">

            <a href="{{ route('catalogue') }}" class="text-decoration-none">
                Catalogue général
            </a>

            <span class="text-muted"> / </span>

            <span class="text-muted">
                {{ $parent->name }}
            </span>

            <span class="text-muted"> / </span>

            <strong>{{ $subcategory->name }}</strong>

        </div>

        {{-- Titre --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div>
                <h3 class="fw-bold mb-1">
                    {{ $subcategory->name }}
                </h3>

                <p class="text-muted mb-0">
                    Découvrez nos produits disponibles dans cette catégorie.
                </p>
            </div>

            <span class="badge bg-light text-dark">
                {{ $products->count() }} produit(s)
            </span>

        </div>

        {{-- Produits issus de la base de données --}}
        <div class="row g-3">

            @forelse($products as $product)

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="card-p d-flex flex-column h-100">

                        {{-- Image --}}
                        <div class="ph" style="background:#E6EEFB">

                            @if(!empty($product->images) && isset($product->images[0]))

                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($product->images[0]) }}"
                                    alt="{{ $product->nom }}"
                                    style="width:100%;height:100%;object-fit:cover;"
                                >

                            @else

                                <i class="bi bi-image"></i>

                            @endif

                        </div>

                        {{-- Informations --}}
                        <div class="p-3 d-flex flex-column flex-grow-1">

                            <div class="ttl">
                                {{ $product->nom }}
                            </div>

                            @if($product->marque)
                                <div class="meta">
                                    {{ $product->marque }}
                                </div>
                            @endif

                            <div class="price">

                                @if($product->prix_echantillon)
                                    FCFA {{ number_format($product->prix_echantillon, 0, ',', ' ') }}
                                    <small>(échantillon)</small>
                                @else
                                    Prix sur demande
                                @endif

                            </div>

                            <div class="meta mb-3">
                                MOQ : {{ $product->moq ?? 1 }} pièce(s)
                            </div>

                            <div class="mt-auto">
                                <a href="#" class="btn btn-out-or btn-sm w-100">
                                    Consulter le produit
                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                {{-- Aucun produit --}}
                <div class="col-12">

                    <div class="text-center py-5">

                        <i class="bi bi-box-seam fs-1 text-muted"></i>

                        <h5 class="fw-bold mt-3">
                            Aucun produit disponible
                        </h5>

                        <p class="text-muted">
                            Les produits publiés dans cette sous-catégorie apparaîtront ici.
                        </p>

                    </div>

                </div>

            @endforelse

        </div>

    </main>


    {{-- Pied de page --}}
    <footer class="mt-5 py-4">

        <div class="container small d-flex flex-wrap justify-content-between gap-3">

            <div>
                <b class="text-white">Planetech Market</b><br>
                Cotonou, Bénin
            </div>

            <div>
                <a href="{{ route('accueil') }}">Accueil</a>
                <br>
                <a href="{{ route('catalogue') }}">Catalogue</a>
                <br>
                <a href="{{ route('boutiques') }}">Boutiques vérifiées</a>
                <br>
                <a href="{{ route('panier') }}">Panier</a>
            </div>

            <div>
                <a href="{{ route('connexion') }}">Connexion</a>
                <br>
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
```
<header class="topbar border-bottom bg-white sticky-top">
    <div class="container-fluid page-fluid px-2 px-md-3 px-xxl-4">
        <div class="d-flex align-items-center gap-2 gap-lg-3 py-2 py-lg-3 flex-wrap flex-lg-nowrap">
            <a class="logo text-decoration-none flex-shrink-0" href="{{ route('accueil') }}">
                Planetech<span>Market</span>
            </a>

            @unless(request()->routeIs('accueil'))
                <form action="{{ route('catalogue') }}" method="GET" class="flex-grow-1 mx-lg-2 order-3 order-lg-2 w-100">
                    <div class="input-group input-group-sm rounded-pill overflow-hidden border bg-light px-2">
                        <span class="input-group-text bg-transparent border-0 text-muted ps-1">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="search"
                            name="q"
                            value="{{ request('q') }}"
                            class="form-control bg-transparent border-0 shadow-none"
                            placeholder="Rechercher un produit, SKU ou boutique…"
                            aria-label="Rechercher un produit"
                        >
                        @if(request()->filled('q'))
                            <a href="{{ url()->current() }}" class="btn btn-link btn-sm text-muted text-decoration-none px-1" title="Effacer">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-or btn-sm rounded-pill px-3 my-1">
                            Chercher
                        </button>
                    </div>
                </form>
            @else
                <div class="flex-grow-1 d-none d-lg-block"></div>
            @endunless

            <div class="d-flex align-items-center gap-1 gap-sm-2 gap-md-3 ms-auto ms-lg-0 order-2 order-lg-3 flex-shrink-0">
                <div class="d-none d-xl-flex align-items-center gap-2 small text-nowrap pe-2 border-end">
                    <span class="lh-1">
                        <span class="text-muted" style="font-size:.72rem;">Livrer à</span><br>
                        <span class="d-inline-flex align-items-center gap-1 fw-bold">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 3 2" width="18" height="12" class="rounded-1 border border-secondary-subtle flex-shrink-0" aria-label="Drapeau du Bénin">
                                <rect width="3" height="2" fill="#E8112D"/>
                                <rect width="3" height="1" fill="#FCD116"/>
                                <rect width="1.2" height="2" fill="#008751"/>
                            </svg>
                            BJ
                        </span>
                    </span>
                    <span class="badge rounded-pill text-bg-light border fw-semibold">FR · XOF</span>
                </div>

                <a href="{{ route('chat') }}" class="hicon d-inline-flex flex-column align-items-center text-decoration-none small px-1">
                    <i class="bi bi-chat-dots fs-5 lh-1"></i>
                    <span class="d-none d-sm-inline mt-1" style="font-size:.72rem;">Messages</span>
                </a>

                <a href="{{ route('panier') }}" class="hicon d-inline-flex flex-column align-items-center text-decoration-none small px-1 position-relative">
                    <i class="bi bi-cart3 fs-5 lh-1"></i>
                    <span class="compteur-panier position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                    @if (! \App\Support\Panier::nombre()) hidden @endif>{{ \App\Support\Panier::nombre() }}</span>
                    <span class="d-none d-sm-inline mt-1" style="font-size:.72rem;">Panier</span>
                </a>

                @auth
                    <a href="{{ route('connexion') }}" class="hicon d-inline-flex flex-column align-items-center text-decoration-none small px-1">
                        <i class="bi bi-person-circle fs-5 lh-1"></i>
                        <span class="d-none d-sm-inline mt-1" style="font-size:.72rem;">Connexion</span>
                    </a>
                @else
                    <a href="{{ route('connexion') }}" class="hicon d-inline-flex flex-column align-items-center text-decoration-none small px-1">
                        <i class="bi bi-person-circle fs-5 lh-1"></i>
                        <span class="d-none d-sm-inline mt-1" style="font-size:.72rem;">Connexion</span>
                    </a>
                @endauth

                <a href="{{ route('inscription') }}" class="btn btn-or btn-sm rounded-pill px-2 px-sm-3 py-2 fw-semibold text-nowrap">
                    <i class="bi bi-shop-window me-sm-1"></i>
                    <span class="d-none d-sm-inline">Créer ma boutique</span>
                    <span class="d-sm-none">Boutique</span>
                </a>
            </div>
        </div>

        <nav class="nav2 d-flex align-items-center gap-3 gap-md-4 py-2 border-top small overflow-x-auto text-nowrap" style="scrollbar-width:none;">
            <a href="#categories" class="fw-semibold d-inline-flex align-items-center gap-1 text-decoration-none">
                <i class="bi bi-list fs-6"></i> Toutes les catégories
            </a>

            <a href="{{ route('boutiques') }}"
               class="text-decoration-none {{ request()->routeIs('boutiques*') ? 'fw-bold text-dark border-bottom border-2 border-warning pb-1' : 'text-secondary' }}">
                Boutiques vérifiées
            </a>

            <a href="{{ route('catalogue') }}"
               class="text-decoration-none {{ request()->routeIs('catalogue*') ? 'fw-bold text-dark border-bottom border-2 border-warning pb-1' : 'text-secondary' }}">
                Catalogue
            </a>

            <span class="ms-auto d-none d-md-flex align-items-center gap-4 text-muted">
                <a href="{{ route('accueil') }}#categories" class="text-decoration-none text-muted">À propos</a>
                <a href="{{ route('chat') }}" class="text-decoration-none text-muted">Centre d'aide</a>
            </span>
        </nav>
    </div>
</header>
@include('partials.panier-ajax')

@include('partials.modal-connexion')
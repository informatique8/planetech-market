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
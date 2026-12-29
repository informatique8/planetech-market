<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Planetech Market')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="ptm-body @yield('body-class')">
    @unless(View::hasSection('no-promo'))
        <div class="promo">
            Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
            <a href="{{ route('catalogue') }}">Profiter</a>
        </div>
    @endunless

    @include('partials.header')
    @include('partials.category-menu')

    @yield('hero')

    <main class="container-fluid page-fluid px-2 px-md-3 px-xxl-4 py-3">
        @yield('content')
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-carousel-target]');
            if (!btn) return;
            const track = document.querySelector(btn.dataset.carouselTarget);
            if (!track) return;
            const dir = btn.dataset.carouselDir === 'prev' ? -1 : 1;
            const card = track.querySelector('[data-carousel-item]');
            const step = card ? card.getBoundingClientRect().width + 12 : 300;
            track.scrollBy({ left: dir * step, behavior: 'smooth' });
        });
    </script>
    @stack('scripts')
</body>
</html>
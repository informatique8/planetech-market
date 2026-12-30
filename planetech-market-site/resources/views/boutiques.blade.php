<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Boutiques vérifiées · Planetech Market</title>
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

        .ptm-body {
            overflow-x: hidden;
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
            › Boutiques vérifiées
        </nav>

        <h3 class="fw-bold mb-3">Boutiques vérifiées</h3>

        <div class="row g-3">
            @forelse ($boutiques as $b)
                @include('partials.boutique-carte')
            @empty
                <p class="text-muted">Aucune boutique vérifiée pour le moment.</p>
            @endforelse
        </div>

        @if(method_exists($boutiques, 'links'))
            <div class="mt-4 d-flex justify-content-center">
                {{ $boutiques->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </main>

    @include('partials.footer')
</body>
</html>
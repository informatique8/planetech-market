<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Commandes · Espace vendeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
    <style>.content .ca { height: auto; }</style>
</head>
<body>
<div class="shell">
    @include('partials.sidebar')
    <div class="main">
        @include('partials.topbar')
        <div class="content">
            @php $f = fn ($v) => number_format($v, 0, ',', ' ') . ' F'; @endphp

            <div class="mb-4">
                <h3 class="fw-bold mb-0">Commandes</h3>
                <small class="text-muted">Une sous-commande par vendeur · commission 5 %</small>
            </div>

            <div class="d-flex gap-2 flex-wrap mb-3">
                <a class="btn btn-sm {{ $statut ? 'btn-o' : 'btn-g' }}" href="{{ route('vendeur.commandes') }}">Toutes</a>
                @foreach (\App\Models\Commande::STATUTS as $cle => [$libelle])
                    <a class="btn btn-sm {{ $statut === $cle ? 'btn-g' : 'btn-o' }}" href="{{ route('vendeur.commandes', ['statut' => $cle]) }}">{{ $libelle }}</a>
                @endforeach
            </div>

            <div class="ca">
                <div class="table-responsive">
                    <table class="tbl">
                        <thead>
                            <tr><th>Commande</th><th>Acheteur</th><th>Articles</th><th>Sous-total</th><th>Commission</th><th>Net vendeur</th><th>Livraison</th><th>Statut</th><th></th></tr>
                        </thead>
                        <tbody>
                            @forelse ($commandes as $c)
                                <tr>
                                    <td><b>{{ $c->numero() }}</b><br><small class="text-muted">{{ $c->created_at?->format('d/m/Y H:i') }}</small></td>
                                    <td>{{ $c->prenom }} {{ $c->nom }}<br><small class="text-muted">{{ $c->zone }}</small></td>
                                    <td>@foreach ($c->lignes as $l)<div>{{ $l->nom }} × {{ $l->quantite }}</div>@endforeach</td>
                                    <td>{{ $f($c->total_articles) }}</td>
                                    <td>{{ $f($c->commission()) }}</td>
                                    <td><b>{{ $f($c->net()) }}</b></td>
                                    <td>{{ $c->libelleMode() }}</td>
                                    <td><span class="pill {{ \App\Models\Commande::STATUTS[$c->statut][1] ?? 'p-m' }}">{{ \App\Models\Commande::STATUTS[$c->statut][0] ?? $c->statut }}</span></td>
                                    <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail', $c->id) }}">Ouvrir</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="9" class="text-muted">Aucune commande.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $commandes->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
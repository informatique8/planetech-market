<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Commande {{ $commande->numero() }} · Espace vendeur</title>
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
            @php
                $f = fn ($v) => number_format($v, 0, ',', ' ') . ' F';
                [$libelle, $classe] = \App\Models\Commande::STATUTS[$commande->statut] ?? [$commande->statut, 'p-m'];
                $rang = ['nouvelle' => 0, 'payee' => 0, 'preparation' => 1, 'expediee' => 2, 'livree' => 3][$commande->statut] ?? 0;
            @endphp

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h3 class="fw-bold mb-0">Commande {{ $commande->numero() }} <span class="pill {{ $classe }}">{{ $libelle }}</span></h3>
                    <small class="text-muted">Passée le {{ $commande->created_at?->format('d/m/Y à H:i') }}</small>
                </div>
                <a class="btn btn-sm btn-o" href="{{ route('vendeur.commandes') }}">← Commandes</a>
            </div>

            @if (session('succes'))
                <div class="alert alert-success">{{ session('succes') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="ca mb-3">
                <div class="row g-2">
                    @foreach (['Reçue', 'En préparation', 'Expédiée', 'Livrée'] as $etape)
                        <div class="col-6 col-md-3">
                            <div class="stp {{ $loop->index <= $rang ? 'done' : '' }}">
                                <span class="nb">{{ $loop->index <= $rang ? '✔' : $loop->iteration }}</span><span>{{ $etape }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="row g-3 align-items-start">
                <div class="col-lg-8">
                    <div class="ca">
                        <h6>Articles</h6>
                        <div class="table-responsive">
                            <table class="tbl">
                                <thead><tr><th>Produit</th><th>Qté</th><th>Prix unitaire</th><th>Montant</th></tr></thead>
                                <tbody>
                                    @foreach ($commande->lignes as $l)
                                        <tr>
                                            <td>{{ $l->nom }} @if ($l->variante) ({{ $l->variante }}) @endif</td>
                                            <td>{{ $l->quantite }}</td>
                                            <td>{{ $f($l->prix_unitaire) }}</td>
                                            <td>{{ $f($l->prix_unitaire * $l->quantite) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="ms-auto mt-3" style="max-width:340px">
                            <div class="d-flex justify-content-between"><span>Marchandise</span><b>{{ $f($commande->total_articles) }}</b></div>
                            <div class="d-flex justify-content-between"><span>Commission (5 %)</span><b>− {{ $f($commande->commission()) }}</b></div>
                            <div class="d-flex justify-content-between border-top pt-1 fs-5"><span>Net vendeur</span><b class="text-success">{{ $f($commande->net()) }}</b></div>
                            <small class="text-muted">Frais de port pour l'acheteur : {{ $f($commande->frais_livraison) }}</small>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="ca mb-3">
                        <h6>Client et livraison</h6>
                        <div class="fw-bold">{{ $commande->prenom }} {{ $commande->nom }}</div>
                        <div><i class="bi bi-telephone"></i> <a href="tel:{{ $commande->telephone }}">{{ $commande->telephone }}</a></div>
                        <div class="text-break"><i class="bi bi-envelope"></i> <a href="mailto:{{ $commande->email }}">{{ $commande->email }}</a></div>
                        <div><i class="bi bi-geo-alt"></i> {{ $commande->zone }}</div>
                        <div><i class="bi bi-truck"></i> {{ $commande->libelleMode() }}</div>
                        @if ($commande->transporteur || $commande->contact_transporteur)
                            <div class="small text-muted mt-2">{{ $commande->transporteur }} {{ $commande->contact_transporteur }}</div>
                        @endif
                        @if ($commande->recu)
                            <a class="small" target="_blank" href="{{ asset('storage/' . $commande->recu) }}">Voir le reçu</a>
                        @endif
                    </div>

                    @if ($commande->statut !== 'livree')
                        <div class="ca">
                            <h6>Action</h6>
                            <form method="POST" action="{{ route('vendeur.commande.avancer', $commande->id) }}" enctype="multipart/form-data">
                                @csrf
                                @if ($commande->statut === 'preparation')
                                    <input name="transporteur" class="form-control mb-2" placeholder="Transporteur / gare (facultatif)">
                                    <input name="contact_transporteur" class="form-control mb-2" placeholder="N° du chauffeur (facultatif)">
                                    <label class="form-label small">Photo du reçu (facultatif)</label>
                                    <input type="file" name="recu" accept="image/*" class="form-control mb-2">
                                @endif
                                <button class="btn btn-g w-100">
                                    {{ ['preparation' => 'Marquer comme expédiée', 'expediee' => 'Marquer comme livrée'][$commande->statut] ?? 'Commencer la préparation' }}
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
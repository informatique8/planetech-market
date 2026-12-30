<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Logistique · Espace vendeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
    @include('partials.sidebar')

    <div class="main">
        @include('partials.topbar')

        <div class="content">
            <div class="mb-4">
                <h3 class="fw-bold mb-0">Logistique</h3>
                <small class="text-muted">Modes proposés, zones desservies et tarifs de livraison</small>
            </div>

            @if (session('succes'))
                <div class="alert alert-success">{{ session('succes') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('vendeur.logistique.update') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-lg-4">
                        <div class="ca">
                            <h6>Modes proposés</h6>

                            @foreach ([
                                'retrait'          => 'Retrait en boutique · 0 FCFA',
                                'livraison_locale' => 'Livraison locale (moto, tricycle, véhicule)',
                                'expedition_gare'  => 'Expédition par gare routière',
                            ] as $champ => $libelle)
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="{{ $champ }}" name="{{ $champ }}" value="1" @checked($logistique->$champ)>
                                    <label class="form-check-label" for="{{ $champ }}">{{ $libelle }}</label>
                                </div>
                            @endforeach

                            <hr>

                            <label class="form-label" for="adresse_retrait">Adresse de retrait</label>
                            <input id="adresse_retrait" name="adresse_retrait" class="form-control mb-2"
                                value="{{ old('adresse_retrait', $logistique->adresse_retrait) }}">

                            <label class="form-label" for="gratuit_des">Livraison gratuite dès (FCFA)</label>
                            <input type="number" id="gratuit_des" name="gratuit_des" min="0" class="form-control"
                                value="{{ old('gratuit_des', $logistique->gratuit_des) }}">
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="ca">
                            <h6>Zones desservies · départ Cotonou Centre</h6>

                            <div class="table-responsive">
                                <table class="tbl">
                                    <thead>
                                        <tr><th>Desservie</th><th>Zone</th><th>Tarif propre (F)</th><th>Grille Planetech</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($grille as $zone => $reference)
                                            @php $z = $logistique->zones[$zone] ?? null; @endphp
                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" name="zones[{{ $loop->index }}][active]" value="1" @checked($z['active'] ?? false) aria-label="Desservir {{ $zone }}"></td>
                                                <td>{{ $zone }}</td>
                                                <td><input type="number" min="0" required class="form-control form-control-sm w-auto" name="zones[{{ $loop->index }}][tarif]" value="{{ old('zones.' . $loop->index . '.tarif', $z['tarif'] ?? $reference) }}"></td>
                                                <td>{{ number_format($reference, 0, ',', ' ') }} F</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <button class="btn btn-g mt-2">Enregistrer mes réglages</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
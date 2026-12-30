<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Profil & dossier légal · Espace vendeur</title>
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
            @if (session('succes'))
                <div class="alert alert-success">{{ session('succes') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="mb-4">
                <h3 class="fw-bold mb-0">Profil & dossier légal</h3>
                <small class="text-muted">Informations boutique, localisation et pièces</small>
            </div>

            <div class="row g-3">
                <div class="col-lg-7">
                    <div class="ca">
                        <h6>Boutique</h6>

                        @if (! $boutique)
                            <p class="mb-0">Envoyez d'abord votre <a href="{{ route('vendeur.activation') }}">dossier d'activation</a>.</p>
                        @else
                            <form method="POST" action="{{ route('vendeur.profil.update') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    @foreach ([
                                        'nom'     => ['Nom de la boutique', $boutique->nom, true],
                                        'phone'   => ['Téléphone', $vendeur->phone, false],
                                        'commune' => ['Commune / Quartier', $boutique->commune, true],
                                        'repere'  => ['Repère visuel', $boutique->repere, true],
                                        'adresse' => ['Adresse entrepôt / boutique', $boutique->adresse, true],
                                    ] as $champ => [$label, $valeur, $obligatoire])
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label" for="{{ $champ }}">{{ $label }}</label>
                                            <input type="text" id="{{ $champ }}" name="{{ $champ }}" class="form-control"
                                                value="{{ old($champ, $valeur) }}" @required($obligatoire)>
                                        </div>
                                    @endforeach

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">E-mail (identifiant de connexion)</label>
                                        <input type="email" class="form-control" value="{{ $vendeur->email }}" disabled>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="logo">Logo de l'entreprise ou photo</label>
                                        <div class="d-flex gap-2 align-items-center">
                                            @if ($boutique->logo)
                                                <img src="{{ asset('storage/' . $boutique->logo) }}" alt="Logo" class="img-thumbnail" style="height:60px">
                                            @endif
                                            <input type="file" id="logo" name="logo" class="form-control" accept=".jpg,.jpeg,.png">
                                        </div>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="form-label" for="presentation">Présentation</label>
                                        <textarea id="presentation" name="presentation" class="form-control" rows="3" maxlength="1000">{{ old('presentation', $boutique->presentation) }}</textarea>
                                    </div>
                                </div>
                                <button class="btn btn-g">Enregistrer</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="col-lg-5 d-flex flex-column">
                    @php
                        $statut = $boutique?->statut;
                        [$classe, $texte] = match ($statut) {
                            'en_attente'      => ['p-w', 'En attente'],
                            'valide', 'actif' => ['p-ok', 'Validé'],
                            'rejete'          => ['p-b', 'Rejeté'],
                            default           => ['p-m', 'Non envoyé'],
                        };
                    @endphp

                    <div class="ca mb-3" style="height:auto">
                        <h6>Dossier légal</h6>
                        <div class="table-responsive">
                            <table class="tbl">
                                <thead><tr><th>Pièce</th><th>Statut</th></tr></thead>
                                <tbody>
                                    @foreach (['RCCM' => 'fichier_rccm', "Pièce d'identité" => 'fichier_identite', 'IFU' => 'fichier_ifu'] as $piece => $champ)
                                        <tr>
                                            <td>{{ $piece }}</td>
                                            <td><span class="pill {{ $boutique?->$champ ? $classe : 'p-m' }}">{{ $boutique?->$champ ? $texte : 'Non envoyé' }}</span></td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td>Frais d'activation 2 000 F</td>
                                        <td><span class="pill {{ $boutique?->paye_le ? 'p-ok' : 'p-m' }}">{{ $boutique?->paye_le ? 'Payés' : 'Non payés' }}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="ca flex-grow-1" style="height:auto">
                        <h6>Badges</h6>
                        <p class="small mb-1"><b>Gris</b> : nouveau vendeur</p>
                        <p class="small mb-1"><b>Bleu</b> : dossier vérifié</p>
                        <p class="small mb-0"><b>Or</b> : confiance (ventes et notes)</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
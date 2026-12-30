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
            @php
                $departLabel = $boutique
                    ? trim(implode(' · ', array_filter([$boutique->commune, $boutique->adresse])))
                    : 'Position boutique non définie';
                $positionAffichee = $positionBoutique ?? $departLabel;
                $tailles = $taillesColis ?? [
                    'petit' => 'Petit colis (≤ 2 kg)',
                    'moyen' => 'Colis moyen (2–10 kg)',
                    'grand' => 'Grand colis (> 10 kg)',
                ];
                $hasOldInput = session()->hasOldInput();
                $zonesEnregistrees = collect(is_array($logistique->zones ?? null) ? $logistique->zones : []);
            @endphp

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Logistique</h3>
                    <small class="text-muted">
                        Départ (boutique) : <strong>{{ $positionAffichee }}</strong>
                    </small>
                </div>
            </div>

            @if (session('succes'))
                <div class="alert alert-success">{{ session('succes') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $erreur)
                            <li>{{ $erreur }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 1. Formulaire d'enregistrement rapide : Destination (select) + Taille (select) + Prix --}}
            <form method="POST" action="{{ route('vendeur.logistique.update') }}" class="ca mb-4">
                @csrf
                <input type="hidden" name="mode_action" value="ajout">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="mb-0">Définir un tarif de livraison</h6>
                        <small class="text-muted">
                            Départ : <strong>{{ $boutique->commune ?? 'Boutique' }}</strong>
                            @if ($boutique?->adresse) · {{ $boutique->adresse }} @endif
                            @if ($boutique?->repere) ({{ $boutique->repere }}) @endif
                        </small>
                    </div>
                </div>

                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label" for="destination">Zone de destination</label>
                        <select id="destination" name="destination" class="form-select" required>
                            <option value="">-- Choisir une zone --</option>
                            @foreach ($grille as $zone => $reference)
                                <option value="{{ $zone }}" @selected(old('destination') === $zone)>
                                    {{ $zone }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="taille_colis">Taille du colis</label>
                        <select id="taille_colis" name="taille_colis" class="form-select" required>
                            @foreach ($tailles as $cle => $libelle)
                                <option value="{{ $cle }}" @selected(old('taille_colis', 'petit') === $cle)>
                                    {{ $libelle }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label" for="prix_colis">Prix (FCFA)</label>
                        <input type="number" id="prix_colis" name="prix_colis" min="0" class="form-control"
                               value="{{ old('prix_colis') }}" placeholder="Ex. 1500" required>
                    </div>

                    <div class="col-md-2">
                        <button type="submit" class="btn btn-g w-100">Enregistrer</button>
                    </div>
                </div>

                <hr class="my-3">

                <div class="d-flex flex-wrap gap-4">
                    @foreach ([
                        'retrait'          => 'Retrait en boutique',
                        'livraison_locale' => 'Livraison locale',
                        'expedition_gare'  => 'Expédition gare',
                    ] as $champ => $libelle)
                        @php
                            $modeActif = $hasOldInput ? (bool) old($champ, false) : (bool) $logistique->$champ;
                        @endphp
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="{{ $champ }}" name="{{ $champ }}" value="1" @checked($modeActif)>
                            <label class="form-check-label" for="{{ $champ }}">{{ $libelle }}</label>
                        </div>
                    @endforeach
                </div>
            </form>

            {{-- 2. Liste des enregistrements avec activation automatique si prix saisi --}}
            <form method="POST" action="{{ route('vendeur.logistique.update') }}" class="ca">
                @csrf
                <input type="hidden" name="mode_action" value="liste">

                @foreach ([
                    'retrait'          => $logistique->retrait,
                    'livraison_locale' => $logistique->livraison_locale,
                    'expedition_gare'  => $logistique->expedition_gare,
                ] as $champ => $val)
                    @if ($val)
                        <input type="hidden" name="{{ $champ }}" value="1">
                    @endif
                @endforeach

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="mb-0">Vos enregistrements (modification directe)</h6>
                        <small class="text-muted">
                            Départ : <strong>{{ $boutique->commune ?? 'Boutique' }}</strong> ·
                            Saisir un prix active automatiquement la zone. Une zone inactive affiche « Prix non défini ».
                        </small>
                    </div>
                    <button type="submit" class="btn btn-g btn-sm">Enregistrer les modifications</button>
                </div>

                <div class="table-responsive">
                    <table class="tbl align-middle">
                        <thead>
                            <tr>
                                <th>Active</th>
                                <th>Trajet</th>
                                <th>Petit colis (F)</th>
                                <th>Moyen colis (F)</th>
                                <th>Grand colis (F)</th>
                                <th>État</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grille as $zone => $reference)
                                @php
                                    $z = $zonesEnregistrees->get($zone, []);
                                    $active = $hasOldInput && old('mode_action') === 'liste'
                                        ? (bool) old("zones.$zone.active", false)
                                        : (bool) ($z['active'] ?? false);
                                    $c = is_array($z['colis'] ?? null) ? $z['colis'] : [];
                                @endphp
                                <tr>
                                    <td>
                                        <input class="form-check-input" type="checkbox"
                                               name="zones[{{ $zone }}][active]" value="1"
                                               @checked($active) aria-label="Activer {{ $zone }}">
                                    </td>
                                    <td>
                                        <strong>{{ $boutique->commune ?? 'Boutique' }}</strong> → {{ $zone }}
                                    </td>
                                    @foreach (['petit', 'moyen', 'grand'] as $taille)
                                        @php
                                            $valBrute = $active ? old("zones.$zone.colis.$taille", $c[$taille] ?? null) : null;
                                            $estDefini = $active && is_numeric($valBrute);
                                        @endphp
                                        <td>
                                            <input type="number" min="0" class="form-control form-control-sm"
                                                   style="width:130px"
                                                   name="zones[{{ $zone }}][colis][{{ $taille }}]"
                                                   value="{{ $estDefini ? (int) $valBrute : '' }}"
                                                   placeholder="Prix non défini">
                                            @if (! $estDefini)
                                                <small class="text-muted d-block mt-1">Prix non défini</small>
                                            @endif
                                        </td>
                                    @endforeach
                                    <td>
                                        <span class="badge {{ $active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $active ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
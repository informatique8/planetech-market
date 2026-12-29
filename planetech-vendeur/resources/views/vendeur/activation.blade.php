<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Activation du compte · Espace vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>

<body>

@php
    $etape = $boutique->etape();
    $pills = [
        'brouillon'          => ['label' => 'Dossier à envoyer',      'class' => 'p-w'],
        'en_attente'         => ['label' => 'En attente de contrôle', 'class' => 'p-w'],
        'rejete'             => ['label' => 'Dossier rejeté',         'class' => 'p-b'],
        'suspendu'           => ['label' => 'Boutique suspendue',      'class' => 'p-b'],
        'valide'             => ['label' => 'Dossier validé',         'class' => 'p-i'],
        'activation_a_payer' => ['label' => 'Activation à payer',     'class' => 'p-i'],
        'actif'              => ['label' => 'Boutique active',        'class' => 'p-g'],
    ];
    $pill = $pills[$boutique->statut] ?? ['label' => $boutique->statut, 'class' => 'p-w'];
    $estValidePourPaiement = in_array($boutique->statut, ['valide', 'activation_a_payer'], true);
@endphp

    <div class="shell">

        @include('partials.sidebar')

        <div class="main">

            @include('partials.topbar')

            <div class="content">

                <div class="mb-4">
                    <h3 class="fw-bold mb-0">Activation du compte</h3>
                    <small class="text-muted">Inscription gratuite · boutique visible après validation et paiement</small>
                </div>

                @if (session('succes'))
                    <div class="alert alert-success">{{ session('succes') }}</div>
                @endif

                @if (session('erreur'))
                    <div class="alert alert-danger">{{ session('erreur') }}</div>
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

                @if ($boutique->statut !== 'actif')
                    <div class="ban mb-3">
                        <b><i class="bi bi-eye-slash"></i> Votre boutique n'est pas visible par les acheteurs.</b>
                        Les outils de gestion restent bloqués tant que le dossier n'est pas validé et les frais d'activation réglés.
                    </div>
                @endif

                <div class="ca mb-3">
                    <div class="row g-3">
                        @foreach (['Compte créé', 'Dossier légal', 'Validation Planetech + e-mail', 'Paiement 2 000 F'] as $libelle)
                            <div class="col-6 col-lg-3">
                                <div class="stp {{ $loop->iteration < $etape ? 'done' : ($loop->iteration === $etape ? 'cur' : '') }}">
                                    <span class="nb">{{ $loop->iteration < $etape ? '✔' : $loop->iteration }}</span>
                                    <span>{{ $libelle }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <details class="acc" @if ($etape === 2) open @endif>

                    <summary>2. Déposer mon dossier légal</summary>

                    @if (in_array($boutique->statut, ['rejete', 'suspendu'], true) && $boutique->motif_rejet)
                        <div class="alert alert-warning mt-3 mb-0">Motif : {{ $boutique->motif_rejet }}</div>
                    @endif

                    <form class="mt-3" method="POST" action="{{ route('vendeur.activation.store') }}" enctype="multipart/form-data">
                        @csrf

                        <fieldset @disabled(! $boutique->modifiable())>

                            <div class="row">

                                @foreach ([
                                    'responsable' => 'Nom du responsable',
                                    'nom'         => 'Nom de la boutique',
                                    'rccm'        => 'N° RCCM',
                                    'ifu'         => 'N° IFU',
                                ] as $champ => $label)
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="{{ $champ }}">{{ $label }}</label>
                                        <input type="text" id="{{ $champ }}" name="{{ $champ }}"
                                            value="{{ old($champ, $boutique->$champ ?? ($champ === 'responsable' ? auth()->user()->name : '')) }}"
                                            class="form-control @error($champ) is-invalid @enderror" required>
                                    </div>
                                @endforeach

                                @foreach ([
                                    'fichier_rccm'     => 'Registre de commerce (RCCM)',
                                    'fichier_identite' => "Pièce d'identité",
                                    'fichier_ifu'      => 'Attestation IFU',
                                ] as $champ => $label)
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label" for="{{ $champ }}">{{ $label }}</label>
                                        <input type="file" id="{{ $champ }}" name="{{ $champ }}" accept=".pdf,.jpg,.jpeg,.png"
                                            class="form-control @error($champ) is-invalid @enderror" @required(! $boutique->$champ)>
                                        <small class="text-muted">
                                            {{ $boutique->$champ ? 'Fichier déjà envoyé' : 'PDF ou image, 2 Mo max' }}
                                        </small>
                                    </div>
                                @endforeach

                                @foreach ([
                                    'commune' => 'Commune / Quartier',
                                    'repere'  => 'Repère visuel (obligatoire)',
                                    'adresse' => 'Adresse entrepôt / boutique',
                                ] as $champ => $label)
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label" for="{{ $champ }}">{{ $label }}</label>
                                        <input type="text" id="{{ $champ }}" name="{{ $champ }}"
                                            value="{{ old($champ, $boutique->$champ) }}"
                                            class="form-control @error($champ) is-invalid @enderror" required>
                                    </div>
                                @endforeach

                                <div class="col-md-6 mb-3">
                                    <label class="form-label" for="logo">Logo de l'entreprise ou photo</label>
                                    <input type="file" id="logo" name="logo" accept=".jpg,.jpeg,.png"
                                        class="form-control @error('logo') is-invalid @enderror" @required(! $boutique->logo)>
                                    @if ($boutique->logo)
                                        <img src="{{ asset('storage/' . $boutique->logo) }}" alt="Logo" class="img-thumbnail mt-2" style="max-height:80px">
                                    @else
                                        <small class="text-muted">Image JPG ou PNG, 2 Mo max</small>
                                    @endif
                                </div>

                            </div>

                            @if ($boutique->modifiable())
                                <button class="btn btn-g">Envoyer mon dossier</button>
                            @endif

                        </fieldset>

                    </form>

                </details>

                <details class="acc" @if ($etape === 3) open @endif>

                    <summary>3. Validation par Planetech</summary>

                    <p class="mt-3 mb-0">
                        Statut : <span class="pill {{ $pill['class'] }}">{{ $pill['label'] }}</span>
                        @if ($boutique->statut === 'en_attente')
                            Vous recevrez un e-mail dès la validation de votre dossier.
                        @elseif ($estValidePourPaiement)
                            Votre dossier est validé. Vous pouvez passer au paiement des frais d'activation.
                        @endif
                    </p>

                </details>

                <details class="acc" @if ($etape === 4) open @endif>

                    <summary>4. Payer les frais d'activation · 2 000 F</summary>

                    <p class="text-muted mt-3 mb-0">
                        @if ($boutique->statut === 'actif')
                            Frais d'activation réglés.
                        @elseif ($estValidePourPaiement)
                            Dossier validé. Le paiement en ligne sera bientôt disponible.
                        @else
                            Disponible après validation du dossier.
                        @endif
                    </p>

                </details>

            </div>

        </div>

    </div>

</body>
</html>
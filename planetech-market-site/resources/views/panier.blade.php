<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Panier · Planetech Market</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body>
    <div class="promo">
        Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
        <a href="{{ route('catalogue') }}">Profiter</a>
    </div>

    @include('partials.header')
    @include('partials.category-menu')

    @php $f = fn ($v) => number_format((float) $v, 0, ',', ' ') . ' FCFA'; @endphp

    <main class="container mt-4">
        <h3 class="fw-bold">Mon panier</h3>

        @if (session('commande_ok'))
            <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('commande_ok') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if ($groupes->isEmpty())
            <p class="text-muted">Votre panier est vide. <a href="{{ route('catalogue') }}">Voir le catalogue</a></p>
        @else
        <div class="row g-3">
            <div class="col-lg-8">
                @foreach ($groupes as $g)
                    <div class="box mb-3">
                        <div class="mb-2">
                            @if ($g['boutique'])
                                <span class="vb vb-bleu">Vérifié</span>
                            @endif
                            <b>Sous-commande · {{ $g['boutique']?->nom ?? 'Planetech Market' }}</b>
                        </div>

                        @foreach ($g['lignes'] as $l)
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 border-bottom py-2">
                                <div class="d-flex gap-2 align-items-center">
                                    @if ($img = \App\Models\Boutique::image($l['produit']))
                                        <img src="{{ $img }}" alt="" class="rounded" style="width:48px;height:48px;object-fit:cover">
                                    @endif
                                    <div>
                                        {{ $l['produit']->nom }} @if ($l['variante']) · {{ $l['variante'] }} @endif<br>
                                        <small class="meta">{{ $f($l['prix']) }} × {{ $l['qte'] }}</small>
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('panier.modifier', $l['cle']) }}" class="d-flex align-items-center gap-1">
                                    @csrf
                                    <button name="action" value="moins" class="btn btn-sm btn-outline-secondary" aria-label="Diminuer" @disabled($l['qte'] <= max(1, $l['produit']->moq))>−</button>
                                    <b class="px-2">{{ $l['qte'] }}</b>
                                    <button name="action" value="plus" class="btn btn-sm btn-outline-secondary" aria-label="Augmenter">+</button>
                                    <button name="action" value="supprimer" class="btn btn-sm text-danger" aria-label="Retirer"><i class="bi bi-trash"></i></button>
                                </form>
                                <b>{{ $f($l['total']) }}</b>
                            </div>
                        @endforeach

                        <div class="mt-2 d-flex flex-wrap gap-2 align-items-center">
                            @if ($g['modes'])
                                <form method="POST" action="{{ route('panier.livraison') }}">
                                    @csrf
                                    <input type="hidden" name="vendeur" value="{{ $g['vendeur'] }}">
                                    <select name="mode" class="form-select w-auto" onchange="this.form.submit()">
                                        @foreach ($g['modes'] as $valeur => $libelle)
                                            <option value="{{ $valeur }}" @selected($g['mode'] === $valeur)>{{ $libelle }}</option>
                                        @endforeach
                                    </select>
                                </form>
                                <small class="{{ $g['desservie'] ? 'meta' : 'text-danger' }}">
                                    {{ $g['desservie'] ? 'Livraison : ' . $f($g['frais']) : 'Zone non desservie par cette boutique' }}
                                </small>
                            @else
                                <small class="meta">Livraison à convenir avec le vendeur</small>
                            @endif
                            <span class="ms-auto">Sous-total : <b>{{ $f($g['sousTotal'] + $g['frais']) }}</b></span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="box">
                    <h6>Livraison</h6>
                    <form method="POST" action="{{ route('panier.livraison') }}">
                        @csrf
                        <label class="small" for="zone">Zone du client</label>
                        <select id="zone" name="zone" class="form-select mb-2" onchange="this.form.submit()">
                            @foreach (\App\Support\Panier::ZONES as $z)
                                <option @selected($zone === $z)>{{ $z }}</option>
                            @endforeach
                        </select>
                    </form>
                    <div class="d-flex justify-content-between"><span>Articles</span><span>{{ $f($groupes->sum('sousTotal')) }}</span></div>
                    <div class="d-flex justify-content-between"><span>Livraison</span><span>{{ $f($groupes->sum('frais')) }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5">
                        <b>Total</b><b class="price">{{ $f($groupes->sum('sousTotal') + $groupes->sum('frais')) }}</b>
                    </div>
                    <button type="button" class="btn btn-or w-100 mt-2" onclick="document.getElementById('fenetreCommande').showModal()">
                        Passer la commande
                    </button>
                </div>
            </div>
        </div>

        <dialog id="fenetreCommande" class="border-0 rounded-4 p-4" style="width:min(460px,92vw)">
            <div class="d-flex justify-content-between mb-3">
                <h5 class="fw-bold mb-0">Vos coordonnées</h5>
                <button type="button" class="btn-close" aria-label="Fermer" onclick="this.closest('dialog').close()"></button>
            </div>
            <form method="POST" action="{{ route('panier.commander') }}">
                @csrf
                @foreach ([
                    'prenom' => ['Prénom', 'text'], 'nom' => ['Nom', 'text'],
                    'telephone' => ['Numéro de téléphone', 'tel'], 'email' => ['Adresse e-mail', 'email'],
                ] as $champ => [$libelle, $type])
                    <label class="form-label" for="{{ $champ }}">{{ $libelle }}</label>
                    <input type="{{ $type }}" id="{{ $champ }}" name="{{ $champ }}" value="{{ old($champ) }}" class="form-control mb-2" required>
                @endforeach
                <button class="btn btn-or w-100 mt-2">Confirmer la commande</button>
            </form>
        </dialog>

        @if ($errors->hasAny(['prenom', 'nom', 'telephone', 'email']))
            <script>document.getElementById('fenetreCommande').showModal();</script>
        @endif
        @endif
    </main>

    @include('partials.footer')
</body>
</html>
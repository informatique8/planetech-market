<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $produit->nom }} · Planetech Market</title>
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

    @php
        $tableau = fn ($v) => is_array($v) ? $v : (json_decode((string) $v, true) ?: []);
        $format = fn ($v) => number_format((float) $v, 0, ',', ' ');

        $images = collect($tableau($produit->images))
            ->map(fn ($i) => \App\Models\Boutique::fichier(is_array($i) ? ($i['path'] ?? $i['url'] ?? null) : $i))
            ->filter()->values();

        $paliers = collect($tableau($produit->prix_degressifs))->filter(fn ($p) => is_numeric($p['prix'] ?? null));
        $variantes = collect($tableau($produit->variantes))->filter(fn ($v) => is_array($v));
        $boutique = $produit->boutique;
        $minimum = $produit->moq ?? 1;
    @endphp

    <main class="container mt-4">
        <div class="row g-3">
            <div class="col-md-5">
                <div class="box text-center" style="background:#E2F3EA">
                    @if ($images->isNotEmpty())
                        <img id="principale" src="{{ $images[0] }}" alt="{{ $produit->nom }}" class="w-100 rounded" style="height:360px;object-fit:contain">
                    @else
                        <div style="font-size:8rem">📦</div>
                    @endif

                    @if ($images->count() > 1)
                        <div class="d-flex flex-wrap justify-content-center gap-2 mt-2">
                            @foreach ($images as $img)
                                <img src="{{ $img }}" alt="" class="rounded border" style="width:60px;height:60px;object-fit:cover;cursor:pointer"
                                     onclick="document.getElementById('principale').src = this.src">
                            @endforeach
                        </div>
                    @endif

                    @if ($produit->video)
                        <video src="{{ \App\Models\Boutique::fichier($produit->video) }}" controls class="w-100 mt-2"></video>
                    @endif
                </div>
            </div>

            <div class="col-md-7">
                <div class="box">
                    <h3 class="fw-bold">{{ $produit->nom }}</h3>

                    @if ($produit->marque)
                        <div class="small text-muted">Marque : {{ $produit->marque }}</div>
                    @endif

                    <div class="mb-2">
                        @if ($boutique)
                            <span class="vb vb-bleu">Vérifié</span>
                            <a href="{{ route('boutique', $boutique) }}">{{ $boutique->nom }}</a> · {{ $boutique->commune }}
                            <div>@include('partials.etoiles', ['b' => $boutique])</div>
                        @else
                            Planetech Market
                        @endif
                    </div>

                    <div class="price fs-3">
                        {{ $paliers->isEmpty() ? 'Prix sur demande' : $format($paliers->max('prix')) . ' FCFA' }}
                    </div>

                    @if ($paliers->isNotEmpty())
                        <table class="table table-sm w-auto mt-2">
                            <thead><tr><th>Quantité</th><th>Prix unitaire</th></tr></thead>
                            <tbody>
                                @foreach ($paliers as $p)
                                    @php
                                        $de = $p['min'] ?? $p['qte_min'] ?? $p['quantite_min'] ?? $p['quantite'] ?? null;
                                        $a = $p['max'] ?? $p['qte_max'] ?? $p['quantite_max'] ?? null;
                                        $prixUnitaire = $p['prix'] ?? null;
                                    @endphp
                                    <tr>
                                        <td>
                                            @if ($de !== null && $de !== '')
                                                {{ $a !== null && $a !== '' ? $de . '–' . $a . ' unités' : $de . '+ unités' }}
                                            @else
                                                —
                                            @endif
                                        </td>
                                        <td>
                                            {{ is_numeric($prixUnitaire) ? $format($prixUnitaire) . ' FCFA' : 'Prix sur demande' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <form action="{{ route('panier') }}">
                        @if ($variantes->isNotEmpty())
                            <b>Variante</b>
                            <div class="mb-3 mt-1">
                                @foreach ($variantes as $v)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="var" id="v{{ $loop->index }}" value="{{ $loop->index }}" @checked($loop->first)>
                                        <label class="form-check-label" for="v{{ $loop->index }}">
                                            {{ $v['nom'] ?? $v['name'] ?? $v['valeur'] ?? 'Option ' . $loop->iteration }}
                                            @if (isset($v['stock']))
                                                <small class="text-muted">(stock {{ $v['stock'] }})</small>
                                            @endif
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <label class="form-label" for="qte"><b>Quantité</b> (minimum {{ $minimum }})</label>
                        <input type="number" id="qte" name="qte" class="form-control w-auto mb-3" min="{{ $minimum }}" value="{{ $minimum }}">

                        <div class="d-flex flex-wrap gap-2">
                            <button class="btn btn-or">Acheter maintenant</button>
                            <a href="{{ route('panier') }}" class="btn btn-out-or">Ajouter au panier</a>
                            @if ($produit->echantillon_autorise)
                                <a href="{{ route('panier') }}" class="btn btn-outline-secondary">
                                    Commander un échantillon
                                    @if ($produit->prix_echantillon) · {{ $format($produit->prix_echantillon) }} FCFA @endif
                                </a>
                            @endif
                        </div>
                    </form>

                    <a href="{{ route('chat', ['produit' => $produit->id]) }}" class="btn btn-outline-primary mt-3">
                        <i class="bi bi-chat-dots"></i> Demander un devis / Négocier
                    </a>

                    <div class="trust mt-3 small">
                        <i class="bi bi-shield-check"></i>
                        <b>Votre argent est bloqué jusqu'à la réception.</b>
                        Il n'est versé au vendeur qu'après validation de votre code OTP.
                    </div>
                </div>

                @if ($produit->description)
                    <div class="box mt-3">
                        <h6>Description</h6>
                        <p class="mb-0" style="white-space:pre-line">{{ $produit->description }}</p>
                    </div>
                @endif

                @if ($boutique && $boutique->avis->isNotEmpty())
                    <div class="box mt-3">
                        <h6>Avis sur la boutique</h6>
                        @foreach ($boutique->avis->sortByDesc('updated_at')->take(3) as $avis)
                            <p class="small mb-1">
                                <span style="color:#f5a623">{{ str_repeat('★', $avis->note) }}</span>
                                {{ $avis->commentaire }} — {{ $avis->nom ?: 'Visiteur' }}
                            </p>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </main>

    @include('partials.footer')
</body>
</html>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Catalogue produits · Espace vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>

<body>
<div class="shell">

    {{-- ===== MENU LATÉRAL ===== --}}
    @include('partials.sidebar')

    <div class="main">

        {{-- ===== BARRE DU HAUT ===== --}}
        <div class="top">
            <form action="{{ route('vendeur.commandes') }}">
                <input class="form-control" placeholder="Rechercher commande, produit, acheteur…">
            </form>

            <span class="ms-auto d-flex align-items-center gap-3">

                <span class="d-none d-md-block">
                    <span class="pill p-ok">Boutique visible</span>
                    <span class="pill p-w">Or · Confiance</span>
                </span>

                <a href="{{ route('vendeur.devis') }}" class="position-relative text-dark fs-5">
                    <i class="bi bi-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                </a>

                <span class="d-flex align-items-center gap-2">
                    <span class="av">☀️</span>
                    <span class="lh-1">
                        <b>SolarTech Cotonou</b><br>
                        <small class="text-muted">Cadjèhoun, Cotonou</small>
                    </span>
                </span>

            </span>
        </div>

        {{-- ===== CONTENU ===== --}}
        <div class="content">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h3 class="fw-bold mb-0">Catalogue produits</h3>
                    <small class="text-muted">Chaque fiche est publiée après validation par Planetech</small>
                </div>
                <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-g" href="{{ route('vendeur.produit-edit') }}">+ Ajouter un produit</a>
                </div>
            </div>

            @if (session('success'))
                <div class="ban mb-3">
                    <i class="bi bi-check-circle-fill text-success"></i> {{ session('success') }}
                </div>
            @endif

            {{-- Filtres --}}
            <div class="d-flex gap-2 flex-wrap mb-3">
                <span class="btn btn-sm btn-g">Tous ({{ $products->count() }})</span>
                <span class="btn btn-sm btn-o">Publiés ({{ $products->where('statut', 'publie')->count() }})</span>
                <span class="btn btn-sm btn-o">En modération ({{ $products->where('statut', 'moderation')->count() }})</span>
                <span class="btn btn-sm btn-o">Refusés ({{ $products->where('statut', 'refuse')->count() }})</span>
                <span class="btn btn-sm btn-o">Ruptures ({{ $products->filter(fn ($p) => $p->stock_total === 0)->count() }})</span>
            </div>

            {{-- Tableau des produits --}}
            <div class="ca">
                <div class="table-responsive">
                    <table class="tbl">
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Catégorie</th>
                                <th>Prix dès</th>
                                <th>MOQ</th>
                                <th>Stock</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @php
                                $stockMax = max(1, (int) $products->max('stock_total'));
                            @endphp

                            @forelse ($products as $product)

                                @php
                                    $statuts = [
                                        'publie'     => ['p-ok', 'Publié'],
                                        'moderation' => ['p-w', 'En modération'],
                                        'refuse'     => ['p-b', 'Refusé'],
                                        'brouillon'  => ['p-m', 'Brouillon'],
                                    ];
                                    [$classe, $libelle] = $statuts[$product->statut] ?? ['p-m', $product->statut];
                                @endphp

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if (! empty($product->images))
                                                <img src="{{ asset('storage/' . $product->images[0]) }}" alt="{{ $product->nom }}" class="rounded" style="width:42px;height:42px;object-fit:cover">
                                            @else
                                                <span class="av">📦</span>
                                            @endif
                                            <span class="lh-sm">
                                                <b>{{ $product->nom }}</b><br>
                                                <small class="text-muted">{{ $product->sku }}</small>
                                            </span>
                                        </div>
                                    </td>
                                    <td>{{ $product->categorie }}</td>
                                    <td>
                                        @if ($product->prix_des !== null)
                                            {{ number_format($product->prix_des, 0, ',', ' ') }} F
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $product->moq }}</td>
                                    <td>
                                        @if ($product->stock_total !== null)
                                            <div class="prog" style="width:90px"><i style="width:{{ round($product->stock_total / $stockMax * 100) }}%"></i></div>
                                            <small>{{ $product->stock_total }} en stock</small>
                                        @else
                                            <small class="text-muted">—</small>
                                        @endif
                                    </td>
                                    <td><span class="pill {{ $classe }}">{{ $libelle }}</span></td>
                                    <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.produits.edit', $product) }}">Modifier</a></td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Aucun produit pour le moment.
                                        <a href="{{ route('vendeur.produit-edit') }}">Ajouter votre premier produit</a>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</div>
<script>
    const boutons = document.querySelectorAll('.content .flex-wrap.mb-3 .btn');
    const lignes = document.querySelectorAll('.tbl tbody tr');
    const statuts = { 'Publiés': 'Publié', 'En modération': 'En modération', 'Refusés': 'Refusé' };

    boutons.forEach(bouton => {
        bouton.style.cursor = 'pointer';

        bouton.addEventListener('click', () => {
            // "Publiés (3)" devient "Publiés"
            const nom = bouton.textContent.split('(')[0].trim();

            lignes.forEach(ligne => {
                const pastille = ligne.querySelector('.pill');
                if (!pastille) return; // ligne "Aucun produit"

                let visible = true;

                if (nom === 'Ruptures') {
                    visible = ligne.cells[4].textContent.trim() === '0 en stock';
                } else if (nom !== 'Tous') {
                    visible = pastille.textContent.trim() === statuts[nom];
                }

                ligne.hidden = !visible;
            });

            // Met en vert le bouton actif
            boutons.forEach(b => {
                b.classList.toggle('btn-g', b === bouton);
                b.classList.toggle('btn-o', b !== bouton);
            });
        });
    });
</script>
</body>
</html>

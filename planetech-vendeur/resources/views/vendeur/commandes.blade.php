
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
</head>
<body>
    <div class="shell">

        @include('partials.sidebar')

        <div class="main">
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

            <div class="content">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Commandes</h3>
                        <small class="text-muted">Une sous-commande par vendeur · commission 5 % · OTP à valider à la remise</small>
                    </div>
                    <div class="d-flex gap-2"></div>
                </div>

                <div class="d-flex gap-2 flex-wrap mb-3">
                    <span class="btn btn-sm btn-g">Toutes</span>
                    <span class="btn btn-sm btn-o">En attente</span>
                    <span class="btn btn-sm btn-o">Payées</span>
                    <span class="btn btn-sm btn-o">En préparation</span>
                    <span class="btn btn-sm btn-o">Expédiées</span>
                    <span class="btn btn-sm btn-o">Livrées</span>
                </div>

                <div class="ca">
                    <div class="table-responsive">
                        <table class="tbl">
                            <thead>
                                <tr>
                                    <th>Commande</th>
                                    <th>Acheteur</th>
                                    <th>Articles</th>
                                    <th>Sous-total</th>
                                    <th>Commission</th>
                                    <th>Net vendeur</th>
                                    <th>Livraison</th>
                                    <th>Statut</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><b>CMD-26-1046-A</b></td>
                                    <td>A. Houngbo<br><small class='text-muted'>Abomey-Calavi</small></td>
                                    <td>Caméra solaire 4G × 2</td>
                                    <td>130 000 F</td>
                                    <td>6 500 F</td>
                                    <td><b>123 500 F</b></td>
                                    <td>Livraison locale</td>
                                    <td><span class="pill p-m">En attente</span></td>
                                    <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                </tr>

                                <tr>
                                    <td><b>CMD-26-1045-A</b></td>
                                    <td>M. Dossou<br><small class='text-muted'>Cotonou</small></td>
                                    <td>Kit 200W × 1</td>
                                    <td>185 000 F</td>
                                    <td>9 250 F</td>
                                    <td><b>175 750 F</b></td>
                                    <td>Retrait boutique</td>
                                    <td><span class="pill p-i">Payée</span></td>
                                    <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                </tr>

                                <tr>
                                    <td><b>CMD-26-1042-B</b></td>
                                    <td>S. Tokpa<br><small class='text-muted'>Parakou</small></td>
                                    <td>Caméra solaire 4G × 10</td>
                                    <td>590 000 F</td>
                                    <td>29 500 F</td>
                                    <td><b>560 500 F</b></td>
                                    <td>Expédition gare routière</td>
                                    <td><span class="pill p-w">En préparation</span></td>
                                    <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                </tr>

                                <tr>
                                    <td><b>CMD-26-1041-A</b></td>
                                    <td>K. Agbo<br><small class='text-muted'>Porto-Novo</small></td>
                                    <td>Lampadaire 120 W × 3</td>
                                    <td>156 000 F</td>
                                    <td>7 800 F</td>
                                    <td><b>148 200 F</b></td>
                                    <td>Livraison locale</td>
                                    <td><span class="pill p-i">Expédiée</span></td>
                                    <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                </tr>

                                <tr>
                                    <td><b>CMD-26-1038-A</b></td>
                                    <td>R. Akpo<br><small class='text-muted'>Bohicon</small></td>
                                    <td>Onduleur 3 kVA × 1</td>
                                    <td>245 000 F</td>
                                    <td>12 250 F</td>
                                    <td><b>232 750 F</b></td>
                                    <td>Expédition gare routière</td>
                                    <td><span class="pill p-ok">Livrée</span></td>
                                    <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    const statuts = {
        'Toutes': '',
        'En attente': 'En attente',
        'Payées': 'Payée',
        'En préparation': 'En préparation',
        'Expédiées': 'Expédiée',
        'Livrées': 'Livrée'
    };

    const boutons = document.querySelectorAll('.content .flex-wrap.mb-3 .btn');
    const lignes = document.querySelectorAll('.tbl tbody tr');

    boutons.forEach(bouton => {
        bouton.style.cursor = 'pointer';

        bouton.addEventListener('click', () => {
            const choix = statuts[bouton.textContent.trim()];

            // Affiche uniquement les commandes du statut choisi
            lignes.forEach(ligne => {
                const statut = ligne.querySelector('.pill').textContent.trim();
                ligne.hidden = choix !== '' && statut !== choix;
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


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Avis & badge · Espace vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>

<body>

    <div class="shell">

        <aside class="sb">

            <a class="logo" href="{{ route('vendeur.dashboard') }}">
                Planetech<span>Vendeur</span>
            </a>

            <h6>Pilotage</h6>

            <a class="n " href="{{ route('vendeur.dashboard') }}">
                <i class="bi bi-speedometer2"></i>Tableau de bord
            </a>

            <a class="n " href="{{ route('vendeur.commandes') }}">
                <i class="bi bi-receipt"></i>Commandes<span class="bd">6</span>
            </a>

            <a class="n " href="{{ route('vendeur.devis') }}">
                <i class="bi bi-chat-dots"></i>Devis & messages<span class="bd">3</span>
            </a>

            <h6>Boutique</h6>

            <a class="n " href="{{ route('vendeur.catalogue') }}">
                <i class="bi bi-box-seam"></i>Catalogue produits
            </a>

            <a class="n " href="{{ route('vendeur.produit-edit') }}">
                <i class="bi bi-plus-square"></i>Ajouter un produit
            </a>

            <a class="n " href="{{ route('vendeur.logistique') }}">
                <i class="bi bi-truck"></i>Logistique
            </a>

            <a class="n on" href="{{ route('vendeur.avis') }}">
                <i class="bi bi-star"></i>Avis & badge
            </a>

            <h6>Finance</h6>

            <a class="n " href="{{ route('vendeur.portefeuille') }}">
                <i class="bi bi-wallet2"></i>Portefeuille
            </a>

            <a class="n " href="{{ route('vendeur.litiges') }}">
                <i class="bi bi-shield-exclamation"></i>Litiges<span class="bd">1</span>
            </a>

            <h6>Compte</h6>

            <a class="n " href="{{ route('vendeur.profil') }}">
                <i class="bi bi-person-badge"></i>Profil & dossier légal
            </a>

            <a class="n mt-4" href="{{ route('vendeur.connexion') }}">
                <i class="bi bi-box-arrow-left"></i>Déconnexion
            </a>

        </aside>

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
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            3
                        </span>
                    </a>

                    <span class="d-flex align-items-center gap-2">

                        <span class="av">☀️</span>

                        <span class="lh-1">
                            <b>SolarTech Cotonou</b>
                            <br>
                            <small class="text-muted">Cadjèhoun, Cotonou</small>
                        </span>

                    </span>

                </span>

            </div>

            <div class="content">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

                    <div>
                        <h3 class="fw-bold mb-0">Avis & badge</h3>
                        <small class="text-muted">Seuls les avis d'acheteurs ayant reçu leur commande sont affichés</small>
                    </div>

                    <div class="d-flex gap-2"></div>

                </div>

                <div class="row g-3 mb-3">

                    <div class="col-lg-4">

                        <div class="ca text-center">

                            <div class="display-4 fw-bold">4,8</div>
                            <div class="stars fs-4">★★★★★</div>
                            <small class="text-muted">128 ventes · avis vérifiés</small>

                        </div>

                    </div>

                    <div class="col-lg-8">

                        <div class="ca">

                            <h6>Progression des badges</h6>

                            <div class="d-flex gap-2 flex-wrap mb-3">
                                <span class="pill p-m">Gris · Nouveau</span>
                                <span class="pill p-i">Bleu · Vérifié</span>
                                <span class="pill p-w">Or · Confiance (actuel)</span>
                            </div>

                            <p class="small text-muted mb-1">
                                Règle d'alerte : sous 3 / 5 sur les 10 dernières ventes, l'administrateur examine votre compte avant toute suspension.
                            </p>

                            <div class="stars">
                                10 dernières ventes : ★★★★★ ★★★★★ ★★★★☆ ★★★★★ ★★★★★ ★★★★★ ★★★★☆ ★★★★★ ★★★★★ ★★★★★
                            </div>

                        </div>

                    </div>

                </div>

                <div class="ca">

                    <div class="table-responsive">

                        <table class="tbl">

                            <thead>
                                <tr>
                                    <th>Acheteur</th>
                                    <th>Produit</th>
                                    <th>Note</th>
                                    <th>Commentaire</th>
                                    <th>Achat</th>
                                    <th>Réponse</th>
                                </tr>
                            </thead>

                            <tbody>

                                <tr>
                                    <td>A. Houngbo</td>
                                    <td>Caméra solaire 4G</td>
                                    <td>
                                        <span class="stars">★★★★★</span>
                                    </td>
                                    <td>Très bonne qualité, livraison rapide.</td>
                                    <td>
                                        <span class="pill p-ok">Vérifié</span>
                                    </td>
                                    <td>

                                        <details>

                                            <summary class="btn btn-sm btn-o">Répondre</summary>

                                            <form class="mt-2">
                                                <textarea class="form-control mb-1"></textarea>
                                                <button class="btn btn-sm btn-g">Publier</button>
                                            </form>

                                        </details>

                                    </td>
                                </tr>

                                <tr>
                                    <td>S. Tokpa</td>
                                    <td>Kit 200W</td>
                                    <td>
                                        <span class="stars">★★★★☆</span>
                                    </td>
                                    <td>Conforme, un peu de retard.</td>
                                    <td>
                                        <span class="pill p-ok">Vérifié</span>
                                    </td>
                                    <td>
                                        <a class="btn btn-sm btn-o" href="#">Répondre</a>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>

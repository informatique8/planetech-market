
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
        <aside class="sb">
            <a class="logo" href="{{ route('vendeur.dashboard') }}">Planetech<span>Vendeur</span></a>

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
            <a class="n on" href="{{ route('vendeur.logistique') }}">
                <i class="bi bi-truck"></i>Logistique
            </a>
            <a class="n " href="{{ route('vendeur.avis') }}">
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
                        <h3 class="fw-bold mb-0">Logistique</h3>
                        <small class="text-muted">Modes proposés, zones desservies et tarifs de livraison</small>
                    </div>
                    <div class="d-flex gap-2"></div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-4">
                        <div class="ca mb-3">
                            <h6>Modes proposés</h6>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="m1" checked>
                                <label class="form-check-label" for="m1">Retrait en boutique · 0 FCFA</label>
                            </div>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="m2" checked>
                                <label class="form-check-label" for="m2">Livraison locale (moto, tricycle, véhicule)</label>
                            </div>

                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" id="m3" checked>
                                <label class="form-check-label" for="m3">Expédition par gare routière</label>
                            </div>

                            <hr>

                            <label class="form-label">Adresse de retrait</label>
                            <input class="form-control mb-2" value="Rue 12, Cadjèhoun, Cotonou">

                            <label class="form-label">Livraison gratuite dès (FCFA)</label>
                            <input type="number" class="form-control" value="150000">
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="ca">
                            <h6>Zones desservies · départ Cotonou Centre</h6>

                            <form>
                                <div class="table-responsive">
                                    <table class="tbl">
                                        <thead>
                                            <tr>
                                                <th>Desservie</th>
                                                <th>Zone</th>
                                                <th>Tarif propre (F)</th>
                                                <th>Grille Planetech</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" checked></td>
                                                <td>Cotonou Centre</td>
                                                <td><input type="number" class="form-control form-control-sm w-auto" value="1000"></td>
                                                <td>1 000 F</td>
                                            </tr>

                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" checked></td>
                                                <td>Abomey-Calavi</td>
                                                <td><input type="number" class="form-control form-control-sm w-auto" value="2500"></td>
                                                <td>2 500 F</td>
                                            </tr>

                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" checked></td>
                                                <td>Porto-Novo</td>
                                                <td><input type="number" class="form-control form-control-sm w-auto" value="3000"></td>
                                                <td>3 000 F</td>
                                            </tr>

                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" checked></td>
                                                <td>Ouidah</td>
                                                <td><input type="number" class="form-control form-control-sm w-auto" value="3500"></td>
                                                <td>3 500 F</td>
                                            </tr>

                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" checked></td>
                                                <td>Bohicon</td>
                                                <td><input type="number" class="form-control form-control-sm w-auto" value="5000"></td>
                                                <td>5 000 F</td>
                                            </tr>

                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" checked></td>
                                                <td>Parakou</td>
                                                <td><input type="number" class="form-control form-control-sm w-auto" value="9000"></td>
                                                <td>9 000 F</td>
                                            </tr>

                                            <tr>
                                                <td><input class="form-check-input" type="checkbox" ></td>
                                                <td>Hors-zone</td>
                                                <td><input type="number" class="form-control form-control-sm w-auto" value="12000"></td>
                                                <td>12 000 F</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <button class="btn btn-g mt-2">Enregistrer mes zones</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

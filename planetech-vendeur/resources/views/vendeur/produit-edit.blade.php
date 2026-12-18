
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Ajouter / modifier un produit · Espace vendeur</title>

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
            <a class="n " href="{{ route('vendeur.dashboard') }}"><i class="bi bi-speedometer2"></i>Tableau de bord</a>
            <a class="n " href="{{ route('vendeur.commandes') }}"><i class="bi bi-receipt"></i>Commandes<span class="bd">6</span></a>
            <a class="n " href="{{ route('vendeur.devis') }}"><i class="bi bi-chat-dots"></i>Devis & messages<span class="bd">3</span></a>

            <h6>Boutique</h6>
            <a class="n " href="{{ route('vendeur.catalogue') }}"><i class="bi bi-box-seam"></i>Catalogue produits</a>
            <a class="n on" href="{{ route('vendeur.produit-edit') }}"><i class="bi bi-plus-square"></i>Ajouter un produit</a>
            <a class="n " href="{{ route('vendeur.logistique') }}"><i class="bi bi-truck"></i>Logistique</a>
            <a class="n " href="{{ route('vendeur.avis') }}"><i class="bi bi-star"></i>Avis & badge</a>

            <h6>Finance</h6>
            <a class="n " href="{{ route('vendeur.portefeuille') }}"><i class="bi bi-wallet2"></i>Portefeuille</a>
            <a class="n " href="{{ route('vendeur.litiges') }}"><i class="bi bi-shield-exclamation"></i>Litiges<span class="bd">1</span></a>

            <h6>Compte</h6>
            <a class="n " href="{{ route('vendeur.profil') }}"><i class="bi bi-person-badge"></i>Profil & dossier légal</a>
            <a class="n mt-4" href="{{ route('vendeur.connexion') }}"><i class="bi bi-box-arrow-left"></i>Déconnexion</a>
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
                        <h3 class="fw-bold mb-0">Ajouter / modifier un produit</h3>
                        <small class="text-muted">Catégorie, attributs, variantes, MOQ, échantillon et prix dégressifs</small>
                    </div>

                    <div class="d-flex gap-2">
                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.catalogue') }}">← Catalogue</a>
                    </div>
                </div>

                <form>
                    <div class="row g-3">
                        <div class="col-lg-8">
                            <div class="ca mb-3">
                                <h6>Informations</h6>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom du produit</label>
                                        <input type="text" class="form-control" value="Caméra solaire 4G extérieure 2K" placeholder="Caméra solaire 4G extérieure 2K">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Marque</label>
                                        <input type="text" class="form-control" value="SolarEye" placeholder="SolarEye">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Référence SKU</label>
                                        <input type="text" class="form-control" value="SE-4G-2K" placeholder="SE-4G-2K">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Catégorie</label>
                                        <select class="form-select">
                                            <option>Électronique › Caméras & Surveillance › Caméras solaires</option>
                                            <option>Énergie solaire › Panneaux & kits</option>
                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="form-label">Description</label>
                                        <textarea class="form-control" rows="3"></textarea>
                                    </div>
                                </div>

                                <h6>Attributs de la catégorie</h6>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Résolution</label>
                                        <input type="text" class="form-control" value="2K (3 Mp)" placeholder="2K (3 Mp)">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Capacité batterie</label>
                                        <input type="text" class="form-control" value="15 000 mAh" placeholder="15 000 mAh">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Puissance panneau</label>
                                        <input type="text" class="form-control" value="10 W" placeholder="10 W">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Connectivité</label>
                                        <input type="text" class="form-control" value="4G / WiFi" placeholder="4G / WiFi">
                                    </div>
                                </div>
                            </div>

                            <div class="ca mb-3">
                                <h6>Variantes (prix et stock)</h6>

                                <div class="table-responsive">
                                    <table class="tbl">
                                        <thead>
                                            <tr>
                                                <th>Variante</th>
                                                <th>Supplément (F)</th>
                                                <th>Stock</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><input class="form-control form-control-sm" value="Blanc"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="0"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="120"></td>
                                            </tr>
                                            <tr>
                                                <td><input class="form-control form-control-sm" value="Noir"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="2000"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="40"></td>
                                            </tr>
                                            <tr>
                                                <td><input class="form-control form-control-sm" value="Double objectif"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="15000"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="15"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <a href="#" class="small">+ Ajouter une variante</a>
                            </div>

                            <div class="ca">
                                <h6>Prix dégressifs</h6>

                                <div class="table-responsive">
                                    <table class="tbl">
                                        <thead>
                                            <tr>
                                                <th>Quantité de</th>
                                                <th>à</th>
                                                <th>Prix unitaire (F)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><input type="number" class="form-control form-control-sm" value="2"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="9"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="65000"></td>
                                            </tr>
                                            <tr>
                                                <td><input type="number" class="form-control form-control-sm" value="10"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="49"></td>
                                                <td><input type="number" class="form-control form-control-sm" value="59000"></td>
                                            </tr>
                                            <tr>
                                                <td><input type="number" class="form-control form-control-sm" value="50"></td>
                                                <td><input type="number" class="form-control form-control-sm" value=""></td>
                                                <td><input type="number" class="form-control form-control-sm" value="54000"></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-4">
                            <div class="ca mb-3">
                                <h6>Médias</h6>

                                <label class="form-label small">Images HD (compressées automatiquement)</label>
                                <input type="file" class="form-control mb-2" multiple accept="image/*">

                                <label class="form-label small">Vidéo de démonstration</label>
                                <input type="file" class="form-control" accept="video/*">
                            </div>

                            <div class="ca mb-3">
                                <h6>Vente</h6>

                                <label class="form-label">MOQ (quantité minimale)</label>
                                <input type="number" class="form-control mb-3" value="2">

                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" id="s1" checked>
                                    <label class="form-check-label" for="s1">Échantillon autorisé</label>
                                </div>

                                <label class="form-label">Prix échantillon (F)</label>
                                <input type="number" class="form-control" value="70000">
                            </div>

                            <button class="btn btn-g w-100 mb-2">Soumettre à la modération</button>
                            <button class="btn btn-o w-100" type="button">Enregistrer en brouillon</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

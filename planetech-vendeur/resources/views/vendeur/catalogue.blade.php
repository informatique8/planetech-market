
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

            <a class="n on" href="{{ route('vendeur.catalogue') }}">
                <i class="bi bi-box-seam"></i>Catalogue produits
            </a>

            <a class="n " href="{{ route('vendeur.produit-edit') }}">
                <i class="bi bi-plus-square"></i>Ajouter un produit
            </a>

            <a class="n " href="{{ route('vendeur.logistique') }}">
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
                        <h3 class="fw-bold mb-0">Catalogue produits</h3>
                        <small class="text-muted">Chaque fiche est publiée après validation par Planetech</small>
                    </div>

                    <div class="d-flex gap-2">
                        <a class="btn btn-sm btn-g" href="{{ route('vendeur.produit-edit') }}">
                            + Ajouter un produit
                        </a>
                    </div>

                </div>

                <div class="d-flex gap-2 flex-wrap mb-3">

                    <span class="btn btn-sm btn-g">Tous (6)</span>
                    <span class="btn btn-sm btn-o">Publiés (4)</span>
                    <span class="btn btn-sm btn-o">En modération (1)</span>
                    <span class="btn btn-sm btn-o">Refusés (1)</span>
                    <span class="btn btn-sm btn-o">Ruptures (2)</span>

                </div>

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

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="av">📹</span>
                                            <span class="lh-sm">
                                                <b>Caméra solaire 4G extérieure 2K</b>
                                                <br>
                                                <small class="text-muted">SE-4G-2K</small>
                                            </span>
                                        </div>
                                    </td>

                                    <td>Caméras solaires</td>
                                    <td>65 000 F</td>
                                    <td>2</td>

                                    <td>
                                        <div class="prog" style="width:90px">
                                            <i style="width:60%"></i>
                                        </div>
                                        <small>120 en stock</small>
                                    </td>

                                    <td>
                                        <span class="pill p-ok">Publié</span>
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.produit-edit') }}">
                                            Modifier
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="av">🔆</span>
                                            <span class="lh-sm">
                                                <b>Kit panneau solaire 200W + batterie</b>
                                                <br>
                                                <small class="text-muted">SB-200W</small>
                                            </span>
                                        </div>
                                    </td>

                                    <td>Panneaux & kits</td>
                                    <td>185 000 F</td>
                                    <td>1</td>

                                    <td>
                                        <div class="prog" style="width:90px">
                                            <i style="width:19%"></i>
                                        </div>
                                        <small>38 en stock</small>
                                    </td>

                                    <td>
                                        <span class="pill p-ok">Publié</span>
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.produit-edit') }}">
                                            Modifier
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="av">📷</span>
                                            <span class="lh-sm">
                                                <b>Caméra IP WiFi 360°</b>
                                                <br>
                                                <small class="text-muted">IM-360</small>
                                            </span>
                                        </div>
                                    </td>

                                    <td>Caméras</td>
                                    <td>14 500 F</td>
                                    <td>5</td>

                                    <td>
                                        <div class="prog" style="width:90px">
                                            <i style="width:100%"></i>
                                        </div>
                                        <small>200 en stock</small>
                                    </td>

                                    <td>
                                        <span class="pill p-w">En modération</span>
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.produit-edit') }}">
                                            Modifier
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="av">🔌</span>
                                            <span class="lh-sm">
                                                <b>Onduleur hybride 3 kVA</b>
                                                <br>
                                                <small class="text-muted">FL-3KVA</small>
                                            </span>
                                        </div>
                                    </td>

                                    <td>Onduleurs</td>
                                    <td>245 000 F</td>
                                    <td>1</td>

                                    <td>
                                        <div class="prog" style="width:90px">
                                            <i style="width:0%"></i>
                                        </div>
                                        <small>0 en stock</small>
                                    </td>

                                    <td>
                                        <span class="pill p-ok">Publié</span>
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.produit-edit') }}">
                                            Modifier
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="av">🔋</span>
                                            <span class="lh-sm">
                                                <b>Batterie gel 200 Ah</b>
                                                <br>
                                                <small class="text-muted">BG-200</small>
                                            </span>
                                        </div>
                                    </td>

                                    <td>Batteries</td>
                                    <td>140 000 F</td>
                                    <td>1</td>

                                    <td>
                                        <div class="prog" style="width:90px">
                                            <i style="width:0%"></i>
                                        </div>
                                        <small>0 en stock</small>
                                    </td>

                                    <td>
                                        <span class="pill p-b">Refusé</span>
                                        <br>
                                        <small class="text-danger">Photos floues</small>
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.produit-edit') }}">
                                            Modifier
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="av">💡</span>
                                            <span class="lh-sm">
                                                <b>Lampadaire solaire 120 W</b>
                                                <br>
                                                <small class="text-muted">LS-120</small>
                                            </span>
                                        </div>
                                    </td>

                                    <td>Éclairage</td>
                                    <td>52 000 F</td>
                                    <td>3</td>

                                    <td>
                                        <div class="prog" style="width:90px">
                                            <i style="width:32%"></i>
                                        </div>
                                        <small>64 en stock</small>
                                    </td>

                                    <td>
                                        <span class="pill p-ok">Publié</span>
                                    </td>

                                    <td>
                                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.produit-edit') }}">
                                            Modifier
                                        </a>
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

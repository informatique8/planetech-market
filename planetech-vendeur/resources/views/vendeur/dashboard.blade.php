<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tableau de bord · Espace vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>

<body>
<div class="shell">

    {{-- ===== MENU LATÉRAL ===== --}}
    <aside class="sb">
        <a class="logo" href="{{ route('vendeur.dashboard') }}">Planetech<span>Vendeur</span></a>

        <h6>Pilotage</h6>
        <a class="n on" href="{{ route('vendeur.dashboard') }}"><i class="bi bi-speedometer2"></i>Tableau de bord</a>
        <a class="n " href="{{ route('vendeur.commandes') }}"><i class="bi bi-receipt"></i>Commandes<span class="bd">6</span></a>
        <a class="n " href="{{ route('vendeur.devis') }}"><i class="bi bi-chat-dots"></i>Devis & messages<span class="bd">3</span></a>

        <h6>Boutique</h6>
        <a class="n " href="{{ route('vendeur.catalogue') }}"><i class="bi bi-box-seam"></i>Catalogue produits</a>
        <a class="n " href="{{ route('vendeur.produit-edit') }}"><i class="bi bi-plus-square"></i>Ajouter un produit</a>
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
                    <h3 class="fw-bold mb-0">Tableau de bord</h3>
                    <small class="text-muted">Bienvenue ! Voici l'activité de votre boutique ce mois-ci</small>
                </div>
                <div class="d-flex gap-2"></div>
            </div>

            <div class="ban mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span>
                    <i class="bi bi-patch-check-fill text-success"></i>
                    <b>Compte activé</b> · boutique visible et vérifiée · badge <b>Or — Confiance</b>
                </span>
                <a class="btn btn-sm btn-g" href="{{ route('vendeur.produit-edit') }}">Ajouter un produit</a>
            </div>

            {{-- Indicateurs --}}
            <div class="row g-3 mb-3">

                <div class="col-6 col-lg">
                    <div class="ca">
                        <div class="kp">
                            <div class="ic"><i class="bi bi-cash-coin"></i></div>
                            <div><b>1 240 000 F</b><span>Ventes du mois</span> <em>▲ 12 %</em></div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="ca">
                        <div class="kp">
                            <div class="ic"><i class="bi bi-box-arrow-in-down"></i></div>
                            <div><b>6</b><span>Commandes à traiter</span> </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="ca">
                        <div class="kp">
                            <div class="ic"><i class="bi bi-exclamation-triangle"></i></div>
                            <div><b>2</b><span>Produits en rupture</span> </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="ca">
                        <div class="kp">
                            <div class="ic"><i class="bi bi-star-fill"></i></div>
                            <div><b>4,8 / 5</b><span>Note moyenne</span> </div>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="ca">
                        <div class="kp">
                            <div class="ic"><i class="bi bi-flag"></i></div>
                            <div><b>1</b><span>Litiges ouverts</span> </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Graphique et portefeuille --}}
            <div class="row g-3 mb-3">

                <div class="col-lg-8">
                    <div class="ca">
                        <h6>Ventes sur 12 semaines</h6>

                        <div class="bars">
                            <i style="height:35%"></i>
                            <i style="height:48%"></i>
                            <i style="height:44%"></i>
                            <i style="height:58%"></i>
                            <i style="height:66%"></i>
                            <i style="height:62%"></i>
                            <i style="height:75%"></i>
                            <i style="height:70%"></i>
                            <i style="height:86%"></i>
                            <i style="height:80%"></i>
                            <i style="height:94%"></i>
                            <i style="height:100%"></i>
                        </div>

                        <div class="d-flex justify-content-between small text-muted mt-2">
                            <span>S1</span>
                            <span>S6</span>
                            <span>S12</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="wallet mb-3">
                        <small>Solde disponible (net des commissions)</small>
                        <b>912 000 F</b>
                        <small>En séquestre : 330 000 F</small>

                        <div class="mt-3">
                            <a class="btn btn-light btn-sm fw-bold" href="{{ route('vendeur.portefeuille') }}">Demander un retrait</a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Commandes et alertes --}}
            <div class="row g-3">

                <div class="col-lg-7">
                    <div class="ca">
                        <h6>Commandes à traiter</h6>

                        <div class="table-responsive">
                            <table class="tbl">
                                <thead>
                                    <tr>
                                        <th>Commande</th>
                                        <th>Acheteur</th>
                                        <th>Articles</th>
                                        <th>Sous-total</th>
                                        <th>Statut</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><b>CMD-26-1046-A</b></td>
                                        <td>A. Houngbo</td>
                                        <td>Caméra solaire 4G × 2</td>
                                        <td>130 000 F</td>
                                        <td><span class="pill p-m">En attente</span></td>
                                        <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                    </tr>
                                    <tr>
                                        <td><b>CMD-26-1045-A</b></td>
                                        <td>M. Dossou</td>
                                        <td>Kit 200W × 1</td>
                                        <td>185 000 F</td>
                                        <td><span class="pill p-i">Payée</span></td>
                                        <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                    </tr>
                                    <tr>
                                        <td><b>CMD-26-1042-B</b></td>
                                        <td>S. Tokpa</td>
                                        <td>Caméra solaire 4G × 10</td>
                                        <td>590 000 F</td>
                                        <td><span class="pill p-w">En préparation</span></td>
                                        <td><a class="btn btn-sm btn-o" href="{{ route('vendeur.commande-detail') }}">Ouvrir</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">

                    <div class="ca mb-3">
                        <h6>Alertes</h6>

                        <div class="mb-2">
                            <i class="bi bi-box-seam text-danger"></i> 2 produits en rupture ·
                            <a href="{{ route('vendeur.catalogue') }}">Réapprovisionner</a>
                        </div>
                        <div class="mb-2">
                            <i class="bi bi-chat-dots text-success"></i> 3 demandes de devis en attente ·
                            <a href="{{ route('vendeur.devis') }}">Répondre</a>
                        </div>
                        <div>
                            <i class="bi bi-clock text-warning"></i> Litige #102 : réponse sous 31 h ·
                            <a href="{{ route('vendeur.litiges') }}">Répondre</a>
                        </div>
                    </div>

                    <div class="ca">
                        <h6>Confiance : 10 dernières ventes</h6>
                        <div class="stars fs-5">★★★★★</div>
                        <small class="text-muted">Moyenne 4,8 / 5. Sous 3 / 5, votre compte serait examiné par l'administrateur.</small>
                    </div>

                </div>

            </div>

        </div>
    </div>

</div>
</body>

</html>

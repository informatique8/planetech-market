
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Portefeuille · Espace vendeur</title>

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
            <a class="n " href="{{ route('vendeur.logistique') }}">
                <i class="bi bi-truck"></i>Logistique
            </a>
            <a class="n " href="{{ route('vendeur.avis') }}">
                <i class="bi bi-star"></i>Avis & badge
            </a>

            <h6>Finance</h6>
            <a class="n on" href="{{ route('vendeur.portefeuille') }}">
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
                        <h3 class="fw-bold mb-0">Portefeuille</h3>
                        <small class="text-muted">Solde net des commissions et demandes de retrait</small>
                    </div>
                    <div class="d-flex gap-2"></div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-lg-4">
                        <div class="wallet">
                            <small>Disponible</small>
                            <b>912 000 F</b>
                            <small>Retirable maintenant</small>
                        </div>
                    </div>

                    <div class="col-6 col-lg">
                        <div class="ca">
                            <div class="kp">
                                <div class="ic">
                                    <i class="bi bi-safe2"></i>
                                </div>
                                <div>
                                    <b>330 000 F</b>
                                    <span>En séquestre</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-6 col-lg">
                        <div class="ca">
                            <div class="kp">
                                <div class="ic">
                                    <i class="bi bi-percent"></i>
                                </div>
                                <div>
                                    <b>62 000 F</b>
                                    <span>Commissions du mois</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-4">
                        <div class="ca">
                            <h6>Demander un retrait</h6>

                            <form>
                                <div class=" mb-3">
                                    <label class="form-label">Montant (FCFA)</label>
                                    <input type="number" class="form-control" value="150000" placeholder="150000">
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="r" id="r0" checked>
                                    <label class="form-check-label" for="r0">MTN MoMo</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="r" id="r1" >
                                    <label class="form-check-label" for="r1">Moov Money</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="r" id="r2" >
                                    <label class="form-check-label" for="r2">Celtiis Cash</label>
                                </div>

                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="r" id="r3" >
                                    <label class="form-check-label" for="r3">Compte bancaire</label>
                                </div>

                                <div class="mt-2">
                                    <div class=" mb-3">
                                        <label class="form-label">Numéro / IBAN</label>
                                        <input type="text" class="form-control" value="+229 01 97 11 22 33" placeholder="+229 01 97 11 22 33">
                                    </div>
                                </div>

                                <button class="btn btn-g w-100">Envoyer la demande</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="ca">
                            <h6>Historique</h6>

                            <div class="table-responsive">
                                <table class="tbl">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Opération</th>
                                            <th>Réf.</th>
                                            <th>Montant</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>17/12</td>
                                            <td>Vente libérée (OTP)</td>
                                            <td>CMD-26-1038-A</td>
                                            <td>+ 232 750 F</td>
                                            <td><span class="pill p-ok">Disponible</span></td>
                                        </tr>

                                        <tr>
                                            <td>17/12</td>
                                            <td>Commission 5 %</td>
                                            <td>CMD-26-1038-A</td>
                                            <td>− 12 250 F</td>
                                            <td><span class="pill p-m">Prélevée</span></td>
                                        </tr>

                                        <tr>
                                            <td>16/12</td>
                                            <td>Demande de retrait</td>
                                            <td>MTN MoMo</td>
                                            <td>− 150 000 F</td>
                                            <td><span class="pill p-w">En attente admin</span></td>
                                        </tr>

                                        <tr>
                                            <td>14/12</td>
                                            <td>Retrait</td>
                                            <td>Banque</td>
                                            <td>− 300 000 F</td>
                                            <td><span class="pill p-ok">Payé</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

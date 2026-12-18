
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Profil & dossier légal · Espace vendeur</title>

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
            <a class="n " href="{{ route('vendeur.produit-edit') }}"><i class="bi bi-plus-square"></i>Ajouter un produit</a>
            <a class="n " href="{{ route('vendeur.logistique') }}"><i class="bi bi-truck"></i>Logistique</a>
            <a class="n " href="{{ route('vendeur.avis') }}"><i class="bi bi-star"></i>Avis & badge</a>

            <h6>Finance</h6>
            <a class="n " href="{{ route('vendeur.portefeuille') }}"><i class="bi bi-wallet2"></i>Portefeuille</a>
            <a class="n " href="{{ route('vendeur.litiges') }}"><i class="bi bi-shield-exclamation"></i>Litiges<span class="bd">1</span></a>

            <h6>Compte</h6>
            <a class="n on" href="{{ route('vendeur.profil') }}"><i class="bi bi-person-badge"></i>Profil & dossier légal</a>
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
                        <h3 class="fw-bold mb-0">Profil & dossier légal</h3>
                        <small class="text-muted">Informations boutique, localisation et pièces</small>
                    </div>

                    <div class="d-flex gap-2"></div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="ca">
                            <h6>Boutique</h6>

                            <form>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Nom de la boutique</label>
                                        <input type="text" class="form-control" value="SolarTech Cotonou" placeholder="SolarTech Cotonou">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Téléphone</label>
                                        <input type="text" class="form-control" value="+229 01 97 11 22 33" placeholder="+229 01 97 11 22 33">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">E-mail</label>
                                        <input type="text" class="form-control" value="contact@solartech.bj" placeholder="contact@solartech.bj">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Commune / Quartier</label>
                                        <input type="text" class="form-control" value="Cotonou · Cadjèhoun" placeholder="Cotonou · Cadjèhoun">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Repère visuel</label>
                                        <input type="text" class="form-control" value="Face à la pharmacie Cadjèhoun" placeholder="Face à la pharmacie Cadjèhoun">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Coordonnées GPS</label>
                                        <input type="text" class="form-control" value="6.3703, 2.3912" placeholder="6.3703, 2.3912">
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="form-label">Présentation</label>
                                        <textarea class="form-control" rows="3">Spécialiste solaire et vidéosurveillance depuis 2019.</textarea>
                                    </div>
                                </div>

                                <button class="btn btn-g">Enregistrer</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ca mb-3">
                            <h6>Dossier légal</h6>

                            <div class="table-responsive">
                                <table class="tbl">
                                    <thead>
                                        <tr>
                                            <th>Pièce</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>RCCM</td>
                                            <td><span class="pill p-ok">Validé</span></td>
                                        </tr>
                                        <tr>
                                            <td>Pièce d'identité</td>
                                            <td><span class="pill p-ok">Validé</span></td>
                                        </tr>
                                        <tr>
                                            <td>IFU</td>
                                            <td><span class="pill p-ok">Validé</span></td>
                                        </tr>
                                        <tr>
                                            <td>Frais d'activation 2 000 F</td>
                                            <td><span class="pill p-ok">Payés</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="ca">
                            <h6>Badges</h6>
                            <p class="small mb-1"><b>Gris</b> : nouveau vendeur</p>
                            <p class="small mb-1"><b>Bleu</b> : dossier vérifié</p>
                            <p class="small mb-0"><b>Or</b> : confiance (ventes et notes)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

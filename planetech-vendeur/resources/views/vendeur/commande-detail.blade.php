
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Commande CMD-26-1042-B · Espace vendeur</title>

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

            <a class="n on" href="{{ route('vendeur.commandes') }}">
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
                        <h3 class="fw-bold mb-0">Commande CMD-26-1042-B</h3>
                        <small class="text-muted">Sous-commande · paiement MTN MoMo reçu et bloqué en séquestre</small>
                    </div>

                    <div class="d-flex gap-2">
                        <a class="btn btn-sm btn-o" href="{{ route('vendeur.commandes') }}">
                            ← Commandes
                        </a>
                    </div>

                </div>

                <div class="row g-3">

                    <div class="col-lg-8">

                        <div class="ca mb-3">

                            <h6>Articles</h6>

                            <div class="table-responsive">

                                <table class="tbl">

                                    <thead>
                                        <tr>
                                            <th>Produit</th>
                                            <th>Qté</th>
                                            <th>Prix unitaire (palier 10–49)</th>
                                            <th>Montant</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr>
                                            <td>📹 Caméra solaire 4G 2K (Blanc)</td>
                                            <td>10</td>
                                            <td>59 000 F</td>
                                            <td>590 000 F</td>
                                        </tr>
                                    </tbody>

                                </table>

                            </div>

                            <div class="text-end mt-2">

                                <div>
                                    Sous-total marchandise : <b>590 000 F</b>
                                </div>

                                <div>
                                    Commission Planetech (5 %) : <b>− 29 500 F</b>
                                </div>

                                <div class="fs-5">
                                    Part nette vendeur : <b class="text-success">560 500 F</b>
                                </div>

                                <small class="text-muted">
                                    Frais de port 9 000 F payés par l'acheteur.
                                </small>

                            </div>

                        </div>

                        <div class="ca mb-3">

                            <h6>Expédition par gare routière</h6>

                            <form class="row g-2">

                                <div class="col-md-6">
                                    <label class="form-label">Compagnie / gare</label>
                                    <select class="form-select">
                                        <option>Atlantique Transport · Cotonou</option>
                                        <option>Ouidah Express</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">N° du chauffeur / convoyeur</label>
                                    <input class="form-control" placeholder="+229 01 …">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Photo du reçu de bagage</label>
                                    <input type="file" class="form-control" accept="image/*">
                                </div>

                                <div class="col-12">
                                    <button class="btn btn-g">Marquer comme expédiée</button>
                                </div>

                            </form>

                        </div>

                        <div class="ca">

                            <h6>Adresse de livraison</h6>

                            <p class="mb-1">
                                <b>S. Tokpa</b> · +229 01 96 10 10 10
                            </p>

                            <p class="mb-0 text-muted">
                                Borgou › Parakou › Zongo · Repère : à côté de la gare routière centrale · GPS 9.3370, 2.6303
                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4">

                        <div class="ca mb-3">

                            <h6>Valider la livraison (OTP)</h6>

                            <p class="small text-muted">
                                À la remise du colis, demandez à l'acheteur son code à 6 chiffres.
                            </p>

                            <form>

                                <input
                                    class="form-control otp mb-3"
                                    maxlength="6"
                                    inputmode="numeric"
                                    pattern="[0-9]{6}"
                                    placeholder="••••••"
                                    required
                                >

                                <button class="btn btn-g w-100">
                                    Valider et libérer 560 500 F
                                </button>

                            </form>

                        </div>

                        <div class="ca">

                            <h6>Suivi</h6>

                            <div class="tl">

                                <div>
                                    <b>Payée</b> · fonds en séquestre
                                    <br>
                                    <small class="text-muted">10/12 09:14</small>
                                </div>

                                <div>
                                    <b>En préparation</b>
                                    <span class="pill p-w">en cours</span>
                                </div>

                                <div class="text-muted">
                                    Expédiée
                                </div>

                                <div class="text-muted">
                                    Livrée · OTP validé
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>
</html>

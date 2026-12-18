<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tableau de bord vendeur · Planetech Market</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

    <div class="auth-top">
        <div class="container d-flex justify-content-between align-items-center py-3">

            <a class="logo" href="index.html">
                Planetech<span>Market</span>
            </a>

            <span>
                <b>Wax d'Ouidah</b>

                <span class="badge text-bg-success">
                    <i class="bi bi-patch-check-fill"></i> Boutique vérifiée
                </span>

                <a href="index.html" class="btn btn-sm btn-out-or ms-2">
                    Déconnexion
                </a>
            </span>

        </div>
    </div>

    <div class="container dash">

        <aside class="box side align-self-start">

            <a href="#" class="on">
                <i class="bi bi-speedometer2"></i>
                Tableau de bord
            </a>

            <a href="#" class="">
                <i class="bi bi-box-seam"></i>
                Catalogue & variantes
            </a>

            <a href="#" class="">
                <i class="bi bi-receipt"></i>
                Commandes & code OTP
            </a>

            <a href="#" class="">
                <i class="bi bi-chat-dots"></i>
                Devis
            </a>

            <a href="#" class="">
                <i class="bi bi-truck"></i>
                Zones de livraison
            </a>

            <a href="#" class="">
                <i class="bi bi-wallet2"></i>
                Portefeuille & retraits
            </a>

        </aside>

        <section>

            <div class="alert alert-success">
                <i class="bi bi-patch-check-fill"></i>
                <b>Compte activé.</b>
                Votre boutique est visible et vérifiée par Planetech.
            </div>

            <div class="row g-3 mb-3">

                <div class="col-6 col-lg">
                    <div class="kpi">
                        <i class="bi bi-cash-coin text-success"></i>
                        <b>1 240 000 F</b>
                        <span>Ventes du mois</span>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="kpi">
                        <i class="bi bi-receipt text-success"></i>
                        <b>38</b>
                        <span>Commandes</span>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="kpi">
                        <i class="bi bi-exclamation-triangle text-success"></i>
                        <b>2</b>
                        <span>Ruptures</span>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="kpi">
                        <i class="bi bi-star-fill text-success"></i>
                        <b>4,6 / 5</b>
                        <span>Note</span>
                    </div>
                </div>

                <div class="col-6 col-lg">
                    <div class="kpi">
                        <i class="bi bi-flag text-success"></i>
                        <b>0</b>
                        <span>Litiges</span>
                    </div>
                </div>

            </div>

            <div class="box mb-3">

                <div class="d-flex justify-content-between mb-2">

                    <h6 class="mb-0">Catalogue</h6>

                    <a class="btn btn-sm btn-or" href="#">
                        <i class="bi bi-plus-lg"></i> Ajouter un produit
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Prix</th>
                                <th>MOQ</th>
                                <th>Stock</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>📹 Caméra solaire 4G extérieure 2K</td>
                                <td>65 000 FCFA</td>
                                <td>2</td>
                                <td>120</td>
                            </tr>

                            <tr>
                                <td>🔆 Kit panneau solaire 200W + batterie</td>
                                <td>185 000 FCFA</td>
                                <td>1</td>
                                <td>30</td>
                            </tr>

                            <tr>
                                <td>🧊 Réfrigérateur 250L double porte</td>
                                <td>195 000 FCFA</td>
                                <td>1</td>
                                <td>22</td>
                            </tr>

                            <tr>
                                <td>🌀 Ventilateur sur pied 18 pouces</td>
                                <td>18 500 FCFA</td>
                                <td>5</td>
                                <td>300</td>
                            </tr>

                        </tbody>

                    </table>

                </div>
            </div>

            <div class="box mb-3">

                <h6>Commande en attente de livraison · Cotonou</h6>

                <p class="small text-muted">
                    Demandez à l'acheteur son code à 6 chiffres pour libérer votre solde net.
                </p>

                <form class="d-flex gap-2 flex-wrap">

                    <input
                        class="form-control fi w-auto"
                        maxlength="6"
                        pattern="[0-9]{6}"
                        inputmode="numeric"
                        placeholder="Code OTP"
                    >

                    <input type="file" class="form-control w-auto">

                    <button class="btn btn-or">
                        Valider la livraison
                    </button>

                </form>

            </div>

            <div class="box">

                <h6>Portefeuille</h6>

                <p class="mb-2">
                    Solde net (après commission) :
                    <b class="price">912 000 FCFA</b>
                </p>

                <a href="#" class="btn btn-out-or">
                    Demander un retrait Mobile Money
                </a>

            </div>

        </section>

    </div>

</body>
</html>
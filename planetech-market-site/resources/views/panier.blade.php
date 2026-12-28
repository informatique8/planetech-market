<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Panier · Planetech Market</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>

    <div class="promo">
        Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
        <a href="catalogue.html">Profiter</a>
    </div>

    @include('partials.header')

    @include('partials.category-menu')

    <main class="container mt-4">

        <h3 class="fw-bold">Mon panier</h3>

        <div class="row g-3">

            <div class="col-lg-8">

                <div class="box mb-3">

                    <div class="mb-2">
                        <span class="vb vb-or">Confiance</span>
                        <b>Sous-commande · SolarTech Cotonou</b>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>
                            📹 Caméra solaire 4G extérieure 2K<br>
                            <small class="meta">65 000 FCFA × 2</small>
                        </div>
                        <b>130 000 FCFA</b>
                    </div>

                    <div class="mt-2 d-flex flex-wrap gap-2 align-items-center">

                        <select class="form-select w-auto">
                            <option>Retrait boutique · 0 F</option>
                            <option selected>Livraison locale · 2 500 FCFA</option>
                            <option>Expédition gare routière</option>
                        </select>

                        <span class="ms-auto">
                            Sous-total : <b>132 500 FCFA</b>
                        </span>

                    </div>
                </div>

                <div class="box mb-3">

                    <div class="mb-2">
                        <span class="vb vb-gris">Nouveau</span>
                        <b>Sous-commande · Wax d'Ouidah</b>
                    </div>

                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>
                            🧵 Pagne Wax 6 yards - motif Cauris<br>
                            <small class="meta">12 500 FCFA × 12</small>
                        </div>
                        <b>150 000 FCFA</b>
                    </div>

                    <div class="mt-2 d-flex flex-wrap gap-2 align-items-center">

                        <select class="form-select w-auto">
                            <option>Retrait boutique · 0 F</option>
                            <option selected>Livraison locale · 1 000 FCFA</option>
                            <option>Expédition gare routière</option>
                        </select>

                        <span class="ms-auto">
                            Sous-total : <b>151 000 FCFA</b>
                        </span>

                    </div>
                </div>

            </div>

            <div class="col-lg-4">

                <div class="box">

                    <h6>Livraison</h6>

                    <label class="small">Zone du client</label>

                    <select class="form-select mb-2">
                        <option>Cotonou</option>
                        <option>Abomey-Calavi</option>
                        <option>Porto-Novo</option>
                        <option>Parakou</option>
                    </select>

                    <div class="d-flex justify-content-between">
                        <span>Articles</span>
                        <span>280 000 FCFA</span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span>Livraison</span>
                        <span>3 500 FCFA</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between fs-5">
                        <b>Total</b>
                        <b class="price">283 500 FCFA</b>
                    </div>

                    <a href="connexion.html" class="btn btn-or w-100 mt-2">
                        Passer la commande
                    </a>

                </div>
            </div>

        </div>
    </main>

    <footer class="mt-5 py-4">

        <div class="container small d-flex flex-wrap justify-content-between gap-3">

            <div>
                <b class="text-white">Planetech Market</b><br>
                Cotonou, Bénin
            </div>

            <div>
                <a href="index.html">Accueil</a><br>
                <a href="catalogue.html">Catalogue</a><br>
                <a href="boutiques.html">Boutiques vérifiées</a><br>
                <a href="panier.html">Panier</a>
            </div>

            <div>
                <a href="connexion.html">Connexion</a><br>
                <a href="inscription.html">Inscription gratuite</a>
            </div>

            <div>
                Votre argent est bloqué<br>
                jusqu'à la réception.
            </div>

        </div>
    </footer>

</body>
</html>
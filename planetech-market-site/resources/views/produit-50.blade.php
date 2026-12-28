<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Caméra solaire 4G extérieure 2K · Planetech Market</title>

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

        <div class="row g-3">

            <div class="col-md-5">

                <div class="box text-center" style="background:#E2F3EA">
                    <div style="font-size:8rem">📹</div>
                    <small class="text-muted">
                        <i class="bi bi-play-circle"></i> Vidéo de démonstration disponible
                    </small>
                </div>

            </div>

            <div class="col-md-7">

                <div class="box">

                    <h3 class="fw-bold">Caméra solaire 4G extérieure 2K</h3>

                    <div class="mb-2">
                        <span class="vb vb-or">Confiance</span>
                        SolarTech Cotonou · Cotonou, Cadjèhoun
                    </div>

                    <div class="price fs-3">65 000 FCFA</div>

                    <table class="table table-sm w-auto mt-2">

                        <thead>
                            <tr>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>2–9 unités</td>
                                <td>65 000 FCFA</td>
                            </tr>

                            <tr>
                                <td>10–49 unités</td>
                                <td>59 000 FCFA</td>
                            </tr>

                            <tr>
                                <td>50+ unités</td>
                                <td>54 000 FCFA</td>
                            </tr>
                        </tbody>

                    </table>

                    <form action="panier.html">

                        <b>Variante</b>

                        <div class="mb-3 mt-1">

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="var" id="v0" checked>
                                <label class="form-check-label" for="v0">
                                    Blanc
                                    <small class="text-muted">(+0 FCFA · stock 120)</small>
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="var" id="v1">
                                <label class="form-check-label" for="v1">
                                    Noir
                                    <small class="text-muted">(+2 000 FCFA · stock 40)</small>
                                </label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="var" id="v2">
                                <label class="form-check-label" for="v2">
                                    Double objectif
                                    <small class="text-muted">(+15 000 FCFA · stock 15)</small>
                                </label>
                            </div>

                        </div>

                        <label class="form-label">
                            <b>Quantité</b> (minimum 2)
                        </label>

                        <input type="number" class="form-control w-auto mb-3" min="2" value="2">

                        <div class="d-flex flex-wrap gap-2">

                            <button class="btn btn-or">
                                Acheter maintenant
                            </button>

                            <a href="panier.html" class="btn btn-out-or">
                                Ajouter au panier
                            </a>

                            <a href="panier.html" class="btn btn-outline-secondary">
                                Commander un échantillon
                            </a>

                        </div>

                    </form>

                    <details class="mt-3">

                        <summary class="btn btn-outline-primary">
                            Demander un devis / Négocier
                        </summary>

                        <form class="mt-2">
                            <textarea class="form-control mb-2" rows="3" placeholder="Quantité, prix visé, délai…"></textarea>
                            <button class="btn btn-or">Envoyer au vendeur</button>
                        </form>

                    </details>

                    <div class="trust mt-3 small">
                        <i class="bi bi-shield-check"></i>
                        <b>Votre argent est bloqué jusqu'à la réception.</b>
                        Il n'est versé au vendeur qu'après validation de votre code OTP.
                    </div>

                </div>

                <div class="box mt-3">

                    <h6>Avis vérifiés</h6>

                    <p class="small mb-1">
                        ⭐⭐⭐⭐⭐ « Livraison rapide à Godomey, conforme. » — Achat vérifié
                    </p>

                    <p class="small mb-0">
                        ⭐⭐⭐⭐ « Bon rapport qualité/prix. » — Achat vérifié, Parakou
                    </p>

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
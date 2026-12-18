
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Activation du compte · Espace vendeur</title>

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

            <h6>Compte non activé</h6>

            <a class="n on" href="{{ route('vendeur.activation') }}">
                <i class="bi bi-patch-check"></i>Activation du compte
            </a>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Tableau de bord
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Commandes
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Devis & messages
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Catalogue produits
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Ajouter un produit
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Logistique
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Avis & badge
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Portefeuille
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Litiges
            </span>

            <span class="lock">
                <i class="bi bi-lock-fill"></i>Profil & dossier légal
            </span>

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
                        <span class="pill p-w">Boutique invisible</span>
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
                        <h3 class="fw-bold mb-0">Activation du compte</h3>
                        <small class="text-muted">Inscription gratuite · boutique visible après validation et paiement</small>
                    </div>

                    <div class="d-flex gap-2"></div>

                </div>

                <div class="ban mb-3">
                    <b>
                        <i class="bi bi-eye-slash"></i>
                        Votre boutique n'est pas visible par les acheteurs.
                    </b>
                    Les outils de gestion restent bloqués tant que le dossier n'est pas validé et les frais d'activation réglés.
                </div>

                <div class="ca mb-3">

                    <div class="row g-3">

                        <div class="col-6 col-lg-3">
                            <div class="stp done">
                                <span class="nb">✔</span>
                                <span>Compte créé</span>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="stp cur">
                                <span class="nb">2</span>
                                <span>Dossier légal</span>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="stp ">
                                <span class="nb">3</span>
                                <span>Validation Planetech + e-mail</span>
                            </div>
                        </div>

                        <div class="col-6 col-lg-3">
                            <div class="stp ">
                                <span class="nb">4</span>
                                <span>Paiement 2 000 F</span>
                            </div>
                        </div>

                    </div>

                </div>

                <details class="acc" open>

                    <summary>2. Déposer mon dossier légal</summary>

                    <form class="mt-3" action="#validation">

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom du responsable</label>
                                <input type="text" class="form-control" value="Jean AGBODJI" placeholder="Jean AGBODJI">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nom de la boutique</label>
                                <input type="text" class="form-control" value="SolarTech Cotonou" placeholder="SolarTech Cotonou">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">N° RCCM</label>
                                <input type="text" class="form-control" value="RB/COT/24B0412" placeholder="RB/COT/24B0412">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">N° IFU</label>
                                <input type="text" class="form-control" value="3202412345678" placeholder="3202412345678">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Registre de commerce (RCCM)</label>
                                <input type="file" class="form-control">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Pièce d'identité</label>
                                <input type="file" class="form-control">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Attestation IFU</label>
                                <input type="file" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Commune / Quartier</label>
                                <input type="text" class="form-control" value="Cotonou · Cadjèhoun" placeholder="Cotonou · Cadjèhoun">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Repère visuel (obligatoire)</label>
                                <input type="text" class="form-control" value="Face à la pharmacie Cadjèhoun" placeholder="Face à la pharmacie Cadjèhoun">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Adresse entrepôt / boutique</label>
                                <input type="text" class="form-control" value="Rue 12, Cadjèhoun" placeholder="Rue 12, Cadjèhoun">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Coordonnées GPS</label>
                                <input type="text" class="form-control" value="6.3703, 2.3912" placeholder="6.3703, 2.3912">
                            </div>

                        </div>

                        <button class="btn btn-g">Envoyer mon dossier</button>

                    </form>

                </details>

                <details class="acc" id="validation">

                    <summary>3. Validation par Planetech</summary>

                    <p class="mt-3 mb-0">
                        Statut :
                        <span class="pill p-w">En attente de contrôle</span>
                        Vous recevrez un e-mail de confirmation dès la validation de votre dossier.
                    </p>

                </details>

                <details class="acc">

                    <summary>4. Payer les frais d'activation · 2 000 F</summary>

                    <form action="{{ route('vendeur.dashboard') }}" class="mt-3">

                        <p class="text-muted">Disponible après validation du dossier.</p>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="p" id="p0" checked>
                            <label class="form-check-label" for="p0">MTN MoMo</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="p" id="p1" >
                            <label class="form-check-label" for="p1">Moov Money</label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="p" id="p2" >
                            <label class="form-check-label" for="p2">Celtiis Cash</label>
                        </div>

                        <button class="btn btn-g mt-3">Payer 2 000 F et activer ma boutique</button>

                    </form>

                </details>

            </div>

        </div>

    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Activation du compte · Planetech Market</title>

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
                <span class="badge text-bg-secondary">
                    <i class="bi bi-eye-slash"></i> Boutique invisible
                </span>
                <a href="index.html" class="btn btn-sm btn-out-or ms-2">Déconnexion</a>
            </span>
        </div>
    </div>

    <div class="container dash">

        <aside class="box side align-self-start">
            <a href="vendeur-dashboard.html" class="on">
                <i class="bi bi-patch-check"></i>Activation du compte
            </a>
            <a class="lock">
                <i class="bi bi-lock-fill"></i>Catalogue & variantes
            </a>
            <a class="lock">
                <i class="bi bi-lock-fill"></i>Commandes & code OTP
            </a>
            <a class="lock">
                <i class="bi bi-lock-fill"></i>Devis
            </a>
            <a class="lock">
                <i class="bi bi-lock-fill"></i>Zones de livraison
            </a>
            <a class="lock">
                <i class="bi bi-lock-fill"></i>Portefeuille & retraits
            </a>
        </aside>

        <section>

            <div class="alert alert-warning">
                <i class="bi bi-eye-slash"></i>
                <b>Votre boutique n'est pas visible par les acheteurs.</b>
                Terminez l'activation ci-dessous pour la publier et accéder à toutes les fonctions.
            </div>

            <div class="box mb-3">
                <div class="row g-3">

                    <div class="col-md-3">
                        <div class="stp done">
                            <span class="n">
                                <i class="bi bi-check"></i>
                            </span>
                            Compte créé
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stp cur">
                            <span class="n">2</span>
                            Dossier légal
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stp">
                            <span class="n">3</span>
                            Validation Planetech
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="stp">
                            <span class="n">4</span>
                            Activation 2 000 FCFA
                        </div>
                    </div>

                </div>
            </div>

            <details class="acc" open>
                <summary>2. Déposer mon dossier légal</summary>

                <form action="#validation" class="mt-3">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom du responsable</label>
                            <input type="text" class="form-control fi" placeholder="">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom de la boutique</label>
                            <input type="text" class="form-control fi" placeholder="">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">N° RCCM</label>
                            <input type="text" class="form-control fi" placeholder="">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">N° IFU</label>
                            <input type="text" class="form-control fi" placeholder="">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pièce d'identité</label>
                            <input type="file" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Document RCCM</label>
                            <input type="file" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Département</label>
                            <select class="form-select fi">
                                <option>Littoral</option>
                                <option>Atlantique</option>
                                <option>Ouémé</option>
                                <option>Zou</option>
                                <option>Borgou</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Commune et quartier</label>
                            <input type="text" class="form-control fi" placeholder="Ouidah, Centre">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Adresse de l'entrepôt</label>
                            <input type="text" class="form-control fi" placeholder="">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Repère visuel (obligatoire)</label>
                            <input type="text" class="form-control fi" placeholder="Derrière la pharmacie…">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Coordonnées GPS</label>
                            <input type="text" class="form-control fi" placeholder="6.3629, 2.0851">
                        </div>

                    </div>

                    <button class="btn btn-or">Envoyer mon dossier</button>
                </form>
            </details>

            <details class="acc" id="validation">
                <summary>3. Validation par Planetech</summary>

                <p class="mt-3 mb-0 text-muted">
                    Statut :
                    <span class="badge text-bg-warning">En attente</span>
                    Planetech examine votre dossier. Vous recevrez un e-mail dès sa validation.
                </p>
            </details>

            <details class="acc">
                <summary>4. Payer l'activation · 2 000 FCFA</summary>

                <form action="vendeur-dashboard-actif.html" class="mt-3">
                    <p class="text-muted">
                        Disponible après validation. Une fois payé, votre boutique devient visible et vérifiée.
                    </p>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pay" id="p0" checked>
                        <label class="form-check-label" for="p0">MTN MoMo</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pay" id="p1">
                        <label class="form-check-label" for="p1">Moov Money</label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="pay" id="p2">
                        <label class="form-check-label" for="p2">Celtiis Cash</label>
                    </div>

                    <button class="btn btn-or mt-3">
                        Payer 2 000 FCFA et activer
                    </button>
                </form>
            </details>

        </section>
    </div>

</body>
</html>
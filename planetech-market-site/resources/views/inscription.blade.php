<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Inscription · Planetech Market</title>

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

            <a href="index.html" class="small text-decoration-none">
                <i class="bi bi-arrow-left"></i> Retour à l'accueil
            </a>
        </div>
    </div>

    <main class="container auth">
        <div class="auth-img">
            🧑🏿‍💻
            <span class="bub" style="left:6%;bottom:22%">
                Livraison partout au Bénin
            </span>
            <span class="bub" style="right:6%;bottom:36%">
                Boutiques vérifiées
            </span>
            <span class="bub" style="left:12%;bottom:8%">
                Argent bloqué jusqu'à la réception
            </span>
        </div>

        <div>
            <h2 class="fw-bold mb-1">Créer un compte gratuit</h2>
            <p class="text-muted">
                Acheteur ou vendeur : l'inscription ne coûte rien.
            </p>

            <a class="sb" href="index.html">
                <i class="bi bi-google text-danger"></i>Continuer avec Google
            </a>

            <a class="sb" href="index.html">
                <i class="bi bi-facebook text-primary"></i>Continuer avec Facebook
            </a>

            <a class="sb" href="index.html">
                <i class="bi bi-phone text-success"></i>Continuer avec MTN MoMo
            </a>

            <div class="sep">
                <span>OU</span>
            </div>

            <form action="index.html">
                <div class="input-group mb-3">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-person"></i>
                    </span>
                    <input type="text" class="form-control fi" placeholder="Nom complet" required>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-telephone"></i>
                    </span>
                    <input type="tel" class="form-control fi" placeholder="+229 01 …" required>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" class="form-control fi" placeholder="Adresse e-mail" required>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" class="form-control fi" placeholder="Mot de passe" required>
                </div>

                <button class="btn btn-or w-100 py-3 mb-2">
                    <i class="bi bi-bag"></i> Créer un compte acheteur
                </button>

                <button class="btn btn-out-or w-100 py-3" formaction="vendeur-dashboard.html">
                    <i class="bi bi-shop"></i> Créer un compte vendeur
                </button>
            </form>

            <p class="small text-muted mt-3">
                Un compte vendeur reste invisible tant qu'il n'est pas activé depuis son tableau de bord.
            </p>

            <p class="text-center mb-0">
                Déjà inscrit ?
                <a href="connexion.html" class="fw-bold">Connexion</a>
            </p>
        </div>
    </main>

</body>
</html>
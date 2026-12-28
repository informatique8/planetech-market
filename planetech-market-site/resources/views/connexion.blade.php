```blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion · Planetech Market</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>

<body>
    <div class="auth-top">
        <div class="container d-flex justify-content-between align-items-center py-3">
            <a class="logo" href="{{ route('accueil') }}">
                Planetech<span>Market</span>
            </a>

            <a href="{{ route('accueil') }}" class="small text-decoration-none">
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
            <h2 class="fw-bold mb-4">Se connecter</h2>

            <a class="sb" href="{{ route('social.redirect', 'google') }}">
                <i class="bi bi-google text-danger"></i>
                Continuer avec Google
            </a>

            <a class="sb" href="{{ route('social.redirect', 'facebook') }}">
                <i class="bi bi-facebook text-primary"></i>
                Continuer avec Facebook
            </a>

            <a class="sb" href="#" onclick="return false;">
                <i class="bi bi-phone text-success"></i>
                Continuer avec MTN MoMo
            </a>

            <div class="sep">
                <span>OU</span>
            </div>

            <form action="{{ route('connexion.login') }}" method="POST">
                @csrf

                <div class="input-group mb-3">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input
                        type="email"
                        name="email"
                        class="form-control fi"
                        placeholder="Adresse e-mail"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                @error('email')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                @error('social')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="input-group mb-3">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input
                        type="password"
                        name="password"
                        class="form-control fi"
                        placeholder="Mot de passe"
                        required
                    >
                </div>

                @error('password')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn btn-or w-100 py-3">
                    Connexion
                </button>
            </form>

            <p class="mt-3 text-center">
                Pas encore de compte ?
                <a href="{{ route('inscription') }}" class="fw-bold">
                    Inscription gratuite
                </a>
            </p>

            <p class="small text-muted text-center mb-0">
                Démo :
                <a href="{{ route('vendeur.dashboard') }}">
                    espace vendeur (non activé)
                </a>
                ·
                <a href="{{ route('vendeur.dashboard.actif') }}">
                    espace vendeur (activé)
                </a>
            </p>
        </div>
    </main>
</body>
</html>
```
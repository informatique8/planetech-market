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
            <a class="logo text-decoration-none" href="{{ route('accueil') }}">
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
            <span class="bub" style="left:6%;bottom:22%">Livraison partout au Bénin</span>
            <span class="bub" style="right:6%;bottom:36%">Boutiques vérifiées</span>
            <span class="bub" style="left:12%;bottom:8%">Argent bloqué jusqu'à la réception</span>
        </div>

        <div>
            <h2 class="fw-bold mb-4">Se connecter</h2>

            @if (session('status'))
                <div class="alert alert-success small py-2 mb-3">
                    {{ session('status') }}
                </div>
            @endif

            @error('social')
                <div class="alert alert-danger small py-2 mb-3">
                    {{ $message }}
                </div>
            @enderror

            <a class="sb" href="{{ route('social.redirect', 'google') }}">
                <i class="bi bi-google text-danger"></i>
                Continuer avec Google
            </a>

            <a class="sb" href="{{ route('social.redirect', 'facebook') }}">
                <i class="bi bi-facebook text-primary"></i>
                Continuer avec Facebook
            </a>

            <button type="button" class="sb disabled" disabled aria-disabled="true" title="Bientôt disponible">
                <i class="bi bi-phone text-success"></i>
                Continuer avec MTN MoMo (bientôt)
            </button>

            <div class="sep">
                <span>OU</span>
            </div>

            <form action="{{ route('connexion.login') }}" method="POST" novalidate>
                @csrf

                <div class="input-group mb-2">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input
                        type="email"
                        name="email"
                        class="form-control fi @error('email') is-invalid @enderror"
                        placeholder="Adresse e-mail"
                        aria-label="Adresse e-mail"
                        autocomplete="email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                @error('email')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="input-group mb-2">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input
                        type="password"
                        name="password"
                        class="form-control fi @error('password') is-invalid @enderror"
                        placeholder="Mot de passe"
                        aria-label="Mot de passe"
                        autocomplete="current-password"
                        required
                    >
                </div>

                @error('password')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="d-flex justify-content-between align-items-center small mb-3">
                    <div class="form-check mb-0">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                        >
                        <label class="form-check-label text-muted" for="remember">
                            Se souvenir de moi
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-or w-100 py-3 fw-semibold">
                    Connexion
                </button>
            </form>

            <p class="mt-3 text-center">
                Pas encore de compte ?
                <a href="{{ route('inscription') }}" class="fw-bold">
                    Inscription gratuite
                </a>
            </p>

            @if (app()->environment('local'))
                <p class="small text-muted text-center mb-0">
                    Démo :
                    <a href="{{ route('vendeur.dashboard') }}">espace vendeur (non activé)</a>
                    ·
                    <a href="{{ route('vendeur.dashboard.actif') }}">espace vendeur (activé)</a>
                </p>
            @endif
        </div>
    </main>
</body>
</html>
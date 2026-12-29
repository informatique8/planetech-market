<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Inscription · Planetech Market</title>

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
            <h2 class="fw-bold mb-1">Créer la Boutique</h2>
            <p class="text-muted">Rejoignez Planetech Market gratuitement.</p>

            @if ($errors->any())
                <div class="alert alert-danger small py-2 mb-3">
                    Veuillez vérifier les informations saisies ci-dessous.
                </div>
            @endif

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

            <form action="{{ route('inscription.register') }}" method="POST" novalidate>
                @csrf

                <div class="input-group mb-2">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-person"></i>
                    </span>
                    <input
                        type="text"
                        name="name"
                        class="form-control fi @error('name') is-invalid @enderror"
                        placeholder="Nom complet"
                        aria-label="Nom complet"
                        autocomplete="name"
                        value="{{ old('name') }}"
                        required
                    >
                </div>
                @error('name')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="input-group mb-2">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-telephone"></i>
                    </span>
                    <input
                        type="tel"
                        name="phone"
                        class="form-control fi @error('phone') is-invalid @enderror"
                        placeholder="+229 01 ..."
                        aria-label="Téléphone"
                        autocomplete="tel"
                        value="{{ old('phone') }}"
                        required
                    >
                </div>
                @error('phone')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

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
                        placeholder="Mot de passe (8 caractères minimum)"
                        aria-label="Mot de passe"
                        autocomplete="new-password"
                        required
                    >
                </div>
                @error('password')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <div class="input-group mb-3">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input
                        type="password"
                        name="password_confirmation"
                        class="form-control fi @error('password_confirmation') is-invalid @enderror"
                        placeholder="Confirmer le mot de passe"
                        aria-label="Confirmer le mot de passe"
                        autocomplete="new-password"
                        required
                    >
                </div>
                @error('password_confirmation')
                    <div class="text-danger small mb-2">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn btn-or w-100 py-3 fw-semibold">
                    <i class="bi bi-shop"></i>
                    Créer ma Boutique
                </button>
            </form>

            <p class="small text-muted mt-3">
                Un compte Boutique reste invisible tant qu'il n'est pas activé depuis son tableau de bord.
            </p>

            <p class="text-center mb-0">
                Déjà inscrit ?
                <a href="{{ route('connexion') }}" class="fw-bold">
                    Connexion
                </a>
            </p>
        </div>
    </main>
</body>
</html>
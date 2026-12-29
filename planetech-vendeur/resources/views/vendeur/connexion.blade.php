<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Connexion vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>

<body class="login">

    <div class="ca" style="max-width:430px;width:92%;padding:2rem">

        <div class="logo2">Planetech<span>Vendeur</span></div>

        <p class="text-muted">Gérez votre boutique, vos commandes et votre portefeuille.</p>

        @if ($errors->any())
    <div class="alert alert-danger small">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('vendeur.connexion') }}">
    @csrf
    <label class="form-label">E-mail ou téléphone</label>
    <input name="identifiant" value="{{ old('identifiant') }}" class="form-control mb-3" required>

    <label class="form-label">Mot de passe</label>
    <input type="password" name="password" class="form-control mb-3" required>

    <button class="btn btn-g w-100 py-2">Se connecter</button>
</form>

        <p class="small text-center mt-3 mb-0">
            Compte non activé ? <a href="{{ route('vendeur.activation') }}">Voir l'activation</a>
        </p>

    </div>

</body>

</html>

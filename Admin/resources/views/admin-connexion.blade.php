<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Connexion Admin · Planetech</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
  <div class="card shadow-sm border-0 p-4" style="width:100%;max-width:400px;">
    <h4 class="fw-bold mb-1">Planetech Admin</h4>
    <p class="text-muted small mb-4">Connexion réservée aux administrateurs.</p>

    @if ($errors->any())
      <div class="alert alert-danger py-2 small">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.connexion.submit') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Adresse e-mail</label>
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
      </div>

      <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
        <label class="form-check-label small" for="remember">Rester connecté</label>
      </div>

      <button type="submit" class="btn btn-dark w-100">Se connecter</button>
    </form>
  </div>
</body>
</html>
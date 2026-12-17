<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Connexion · Planetech Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body class="login">
  <div class="ca" style="max-width:430px;width:92%;padding:2rem">
    <div class="logo2">Planetech<span>Admin</span></div>
    <p class="text-muted">Espace réservé au Super Administrateur.</p>
    <form action="{{ route('admin.dashboard') }}" method="GET">
      <label class="form-label">E-mail</label>
      <input type="email" class="form-control mb-3" required placeholder="admin@planetech.bj">
      <label class="form-label">Mot de passe</label>
      <input type="password" class="form-control mb-3" required>
      <label class="form-label">Code de vérification (6 chiffres)</label>
      <input class="form-control mb-3" maxlength="6" inputmode="numeric" placeholder="••••••">
      <button type="submit" class="btn btn-g w-100 py-2">Se connecter</button>
    </form>
  </div>
</body>
</html>
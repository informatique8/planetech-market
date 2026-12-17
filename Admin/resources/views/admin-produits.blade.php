<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Modération des produits · Planetech Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
  <aside class="sb">
    <a class="logo" href="{{ route('admin.dashboard') }}">Planetech<span>Admin</span></a>
    <h6>Pilotage</h6>
    <a class="n" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Tableau de bord</a>
    <a class="n" href="{{ route('admin.commandes') }}"><i class="bi bi-receipt"></i>Commandes</a>
    <h6>Vendeurs</h6>
    <a class="n" href="{{ route('admin.vendeurs') }}"><i class="bi bi-shop"></i>Dossiers &amp; vendeurs<span class="bd">7</span></a>
    <a class="n on" href="{{ route('admin.produits') }}"><i class="bi bi-box-seam"></i>Modération produits<span class="bd">12</span></a>
    <a class="n" href="{{ route('admin.avis') }}"><i class="bi bi-star"></i>Avis vérifiés</a>
    <h6>Catalogue</h6>
    <a class="n" href="{{ route('admin.categories') }}"><i class="bi bi-diagram-3"></i>Catégories &amp; attributs</a>
    <h6>Finance</h6>
    <a class="n" href="{{ route('admin.finance') }}"><i class="bi bi-cash-coin"></i>Commissions &amp; revenus</a>
    <a class="n" href="{{ route('admin.retraits') }}"><i class="bi bi-wallet2"></i>Retraits vendeurs<span class="bd">5</span></a>
    <h6>Opérations</h6>
    <a class="n" href="{{ route('admin.logistique') }}"><i class="bi bi-truck"></i>Logistique globale</a>
    <a class="n" href="{{ route('admin.litiges') }}"><i class="bi bi-shield-exclamation"></i>Litiges<span class="bd">3</span></a>
    <h6>Système</h6>
    <a class="n" href="{{ route('admin.acheteurs') }}"><i class="bi bi-people"></i>Acheteurs</a>
    <a class="n" href="{{ route('admin.parametres') }}"><i class="bi bi-gear"></i>Paramètres &amp; audit</a>
    <a class="n mt-4" href="{{ route('admin.connexion') }}"><i class="bi bi-box-arrow-left"></i>Déconnexion</a>
  </aside>
  <div class="main">
    <div class="top">
      <form action="{{ route('admin.vendeurs') }}">
        <input class="form-control" placeholder="Rechercher vendeur, commande, litige…">
      </form>
      <span class="ms-auto d-flex align-items-center gap-3">
        <a href="{{ route('admin.litiges') }}" class="position-relative text-dark fs-5">
          <i class="bi bi-bell"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
        </a>
        <span class="d-flex align-items-center gap-2">
          <span class="av">🛡️</span>
          <span class="lh-1"><b>Super Admin</b><br><small class="text-muted">Planetech</small></span>
        </span>
      </span>
    </div>
    <div class="content">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
          <h3 class="fw-bold mb-0">Modération des produits</h3>
          <small class="text-muted">Validation avant publication (anti-fraude)</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>
      <div class="d-flex gap-2 flex-wrap mb-3">
        <span class="btn btn-sm btn-g">À modérer (12)</span>
        <span class="btn btn-sm btn-o">Signalés (2)</span>
        <span class="btn btn-sm btn-o">Publiés</span>
        <span class="btn btn-sm btn-o">Refusés</span>
      </div>
      <div class="ca">
        <div class="table-responsive">
          <table class="tbl">
            <thead>
              <tr>
                <th>Produit</th>
                <th>Vendeur</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Contrôles</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">📹</span><span class="lh-sm"><b>Caméra solaire 4G 2K</b><br><small class="text-muted"></small></span></div></td>
                <td>SolarTech Cotonou</td>
                <td>Énergie solaire</td>
                <td>65 000 F</td>
                <td><small>✔ Photos HD · ✔ Prix cohérent · ✔ Description</small></td>
                <td><span class="pill p-w">À modérer</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Refuser</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du refus"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">🧵</span><span class="lh-sm"><b>Pagne Wax 6 yards Cauris</b><br><small class="text-muted"></small></span></div></td>
                <td>Wax d'Ouidah</td>
                <td>Textiles</td>
                <td>14 000 F</td>
                <td><small>✔ Photos HD · ✔ Prix cohérent · ✔ Description</small></td>
                <td><span class="pill p-w">À modérer</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Refuser</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du refus"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">🔩</span><span class="lh-sm"><b>Fer à béton 10 mm</b><br><small class="text-muted"></small></span></div></td>
                <td>Quincaillerie Dantokpa</td>
                <td>Matériaux</td>
                <td>4 300 F</td>
                <td><small>✔ Photos HD · ✔ Prix cohérent · ✔ Description</small></td>
                <td><span class="pill p-w">À modérer</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Refuser</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du refus"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">🌾</span><span class="lh-sm"><b>Gari blanc 25 kg</b><br><small class="text-muted"></small></span></div></td>
                <td>Agro Zou Bohicon</td>
                <td>Agroalimentaire</td>
                <td>12 500 F</td>
                <td><small>✔ Photos HD ·
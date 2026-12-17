<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Demandes de retrait · Planetech Admin</title>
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
    <a class="n" href="{{ route('admin.produits') }}"><i class="bi bi-box-seam"></i>Modération produits<span class="bd">12</span></a>
    <a class="n" href="{{ route('admin.avis') }}"><i class="bi bi-star"></i>Avis vérifiés</a>
    <h6>Catalogue</h6>
    <a class="n" href="{{ route('admin.categories') }}"><i class="bi bi-diagram-3"></i>Catégories &amp; attributs</a>
    <h6>Finance</h6>
    <a class="n" href="{{ route('admin.finance') }}"><i class="bi bi-cash-coin"></i>Commissions &amp; revenus</a>
    <a class="n on" href="{{ route('admin.retraits') }}"><i class="bi bi-wallet2"></i>Retraits vendeurs<span class="bd">5</span></a>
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
          <h3 class="fw-bold mb-0">Demandes de retrait</h3>
          <small class="text-muted">Validation des paiements vers Mobile Money / banque</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>
      <div class="ca">
        <div class="table-responsive">
          <table class="tbl">
            <thead>
              <tr>
                <th>Vendeur</th>
                <th>Montant</th>
                <th>Destination</th>
                <th>Solde dispo</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">☀️</span><span class="lh-sm"><b>SolarTech Cotonou</b><br><small class="text-muted"></small></span></div></td>
                <td><b>150 000 F</b></td>
                <td>MTN MoMo · +229 01 97 11 22 33</td>
                <td>912 000 F</td>
                <td><span class="pill p-w">En attente</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Rejeter</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du rejet"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">🧊</span><span class="lh-sm"><b>Maison Calavi Électro</b><br><small class="text-muted"></small></span></div></td>
                <td><b>320 000 F</b></td>
                <td>Banque · BOA Bénin</td>
                <td>1 450 000 F</td>
                <td><span class="pill p-w">En attente</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Rejeter</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du rejet"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">🌾</span><span class="lh-sm"><b>Agro Zou Bohicon</b><br><small class="text-muted"></small></span></div></td>
                <td><b>80 000 F</b></td>
                <td>Moov Money · +229 01 96 44 55 66</td>
                <td>210 000 F</td>
                <td><span class="pill p-w">En attente</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Rejeter</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du rejet"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">🧵</span><span class="lh-sm"><b>Wax d'Ouidah</b><br><small class="text-muted"></small></span></div></td>
                <td><b>45 000 F</b></td>
                <td>Celtiis Cash · +229 01 95 77 88 99</td>
                <td>120 000 F</td>
                <td><span class="pill p-w">En attente</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Rejeter</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du rejet"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
              <tr>
                <td><div class="d-flex align-items-center gap-2"><span class="av">🧱</span><span class="lh-sm"><b>BâtiPlus Porto-Novo</b><br><small class="text-muted"></small></span></div></td>
                <td><b>500 000 F</b></td>
                <td>Banque · Ecobank</td>
                <td>780 000 F</td>
                <td><span class="pill p-w">En attente</span></td>
                <td>
                  <a class="btn btn-sm btn-g" href="#">Approuver</a>
                  <details class="d-inline-block">
                    <summary class="btn btn-sm btn-outline-danger">Rejeter</summary>
                    <form class="mt-2" style="min-width:230px">
                      <textarea class="form-control mb-1" required placeholder="Motif du rejet"></textarea>
                      <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </form>
                  </details>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
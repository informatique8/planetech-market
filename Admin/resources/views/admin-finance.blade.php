<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Commissions &amp; revenus · Planetech Admin</title>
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
    <a class="n on" href="{{ route('admin.finance') }}"><i class="bi bi-cash-coin"></i>Commissions &amp; revenus</a>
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
          <h3 class="fw-bold mb-0">Commissions &amp; revenus</h3>
          <small class="text-muted">Frais d'activation, taux par catégorie, revenus Planetech</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-percent"></i></div>
              <div><b>1 190 000 F</b><span>Commissions du mois</span></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-person-check"></i></div>
              <div><b>36 000 F</b><span>Activations (18 × 2 000)</span></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-truck"></i></div>
              <div><b>254 000 F</b><span>Marge logistique</span></div>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-lg-7">
          <div class="ca">
            <h6>Taux de commission par catégorie</h6>
            <form>
              <div class="table-responsive">
                <table class="tbl">
                  <thead>
                    <tr>
                      <th>Catégorie</th>
                      <th>Taux %</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>Énergie solaire &amp; sécurité</td>
                      <td><input type="number" class="form-control form-control-sm w-auto" value="5" min="0" max="30"></td>
                    </tr>
                    <tr>
                      <td>Électroménager</td>
                      <td><input type="number" class="form-control form-control-sm w-auto" value="6" min="0" max="30"></td>
                    </tr>
                    <tr>
                      <td>Matériaux de construction</td>
                      <td><input type="number" class="form-control form-control-sm w-auto" value="4" min="0" max="30"></td>
                    </tr>
                    <tr>
                      <td>Textiles &amp; pagnes</td>
                      <td><input type="number" class="form-control form-control-sm w-auto" value="7" min="0" max="30"></td>
                    </tr>
                    <tr>
                      <td>Téléphonie &amp; informatique</td>
                      <td><input type="number" class="form-control form-control-sm w-auto" value="5" min="0" max="30"></td>
                    </tr>
                    <tr>
                      <td>Agroalimentaire</td>
                      <td><input type="number" class="form-control form-control-sm w-auto" value="3" min="0" max="30"></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="d-flex gap-2 align-items-end mt-3">
                <div>
                  <label class="form-label small">Frais d'activation vendeur (FCFA)</label>
                  <input class="form-control" value="2000">
                </div>
                <button type="submit" class="btn btn-g">Enregistrer</button>
              </div>
            </form>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="ca">
            <h6>Exemple de calcul</h6>
            <p class="mb-1">Sous-total marchandise : <b>280 000 F</b></p>
            <p class="mb-1">Commission 5 % : <b>14 000 F</b></p>
            <p class="mb-3">Part nette vendeur : <b class="text-success">266 000 F</b></p>
            <small class="text-muted">Commission = sous-total × taux de la catégorie (+ frais fixes éventuels). Le net est débloqué à la validation de l'OTP.</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Litige #102 · Colis vide ou non conforme · Planetech Admin</title>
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
    <a class="n" href="{{ route('admin.retraits') }}"><i class="bi bi-wallet2"></i>Retraits vendeurs<span class="bd">5</span></a>
    <h6>Opérations</h6>
    <a class="n" href="{{ route('admin.logistique') }}"><i class="bi bi-truck"></i>Logistique globale</a>
    <a class="n on" href="{{ route('admin.litiges') }}"><i class="bi bi-shield-exclamation"></i>Litiges<span class="bd">3</span></a>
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
          <h3 class="fw-bold mb-0">Litige #102 · Colis vide ou non conforme</h3>
          <small class="text-muted">Écran unique d'arbitrage</small>
        </div>
        <div class="d-flex gap-2">
          <a class="btn btn-sm btn-o" href="{{ route('admin.litiges') }}">← Retour</a>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-lg-7">
          <div class="ca mb-3">
            <h6>Historique horodaté</h6>
            <div class="tl">
              <div><b>10/12 09:14</b> Commande payée · 65 000 F bloqués</div>
              <div><b>11/12 16:02</b> Expédiée · gare Atlantique Transport</div>
              <div><b>12/12 11:40</b> Livrée · OTP validé</div>
              <div><b>13/12 08:55</b> Litige ouvert par M. Dossou</div>
              <div><b>13/12 10:20</b> Fonds gelés · vendeur notifié</div>
            </div>
          </div>
          <div class="ca mb-3">
            <h6>Messages</h6>
            <div class="bb in"><small class="text-muted">Acheteur</small><br>Le colis ne contenait que l'emballage.</div>
            <div class="bb out"><small class="text-muted">Vendeur</small><br>La caméra était dans le carton, voici la photo de départ.</div>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="ca">
                <h6>Photos &amp; reçu de gare</h6>
                <div class="d-flex gap-2">
                  <div class="doc flex-fill fs-2">📦</div>
                  <div class="doc flex-fill fs-2">📷</div>
                  <div class="doc flex-fill fs-2">🧾</div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="ca">
                <h6>Journal des codes OTP</h6>
                <div class="table-responsive">
                  <table class="tbl">
                    <thead>
                      <tr>
                        <th>Heure</th>
                        <th>Événement</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>12/12 11:40</td>
                        <td>Code saisi · valide</td>
                      </tr>
                      <tr>
                        <td>12/12 11:38</td>
                        <td>Code envoyé à l'acheteur</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="ca">
            <h6>Décision de l'administrateur</h6>
            <form>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="d" id="d0" required>
                <label class="form-check-label" for="d0">Rembourser l'acheteur</label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="d" id="d1" required>
                <label class="form-check-label" for="d1">Payer le vendeur</label>
              </div>
              <div class="form-check mb-2">
                <input class="form-check-input" type="radio" name="d" id="d2" required>
                <label class="form-check-label" for="d2">Partager le montant</label>
              </div>
              <input type="number" class="form-control mb-2" placeholder="Part acheteur si partage (FCFA)">
              <textarea class="form-control mb-3" rows="4" required placeholder="Motif écrit obligatoire (visible des deux parties)"></textarea>
              <button type="submit" class="btn btn-g w-100">Rendre la décision</button>
            </form>
            <small class="text-muted d-block mt-3">La décision est journalisée. Le vendeur peut demander un réexamen une seule fois.</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
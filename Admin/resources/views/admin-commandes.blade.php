<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Commandes &amp; sous-commandes · Planetech Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
   @include('aside')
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
          <h3 class="fw-bold mb-0">Commandes &amp; sous-commandes</h3>
          <small class="text-muted">Une sous-commande par vendeur, avec son OTP</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>
      <div class="d-flex gap-2 flex-wrap mb-3">
        <span class="btn btn-sm btn-g">Toutes</span>
        <span class="btn btn-sm btn-o">Payées</span>
        <span class="btn btn-sm btn-o">En préparation</span>
        <span class="btn btn-sm btn-o">Expédiées</span>
        <span class="btn btn-sm btn-o">Livrées</span>
        <span class="btn btn-sm btn-o">En litige</span>
      </div>
      <div class="ca">
        <div class="table-responsive">
          <table class="tbl">
            <thead>
              <tr>
                <th>Sous-commande</th>
                <th>Acheteur</th>
                <th>Vendeur</th>
                <th>Total</th>
                <th>Livraison</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th>Séquestre</th>
                <th>OTP</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><b>CMD-26-1041-A</b></td>
                <td>A. Houngbo</td>
                <td>SolarTech Cotonou</td>
                <td>130 000 F</td>
                <td>Livraison locale</td>
                <td>MTN MoMo</td>
                <td><span class="pill p-ok">Livrée</span></td>
                <td><span class="pill p-ok">Libéré</span></td>
                <td>✔</td>
              </tr>
              <tr>
                <td><b>CMD-26-1042-A</b></td>
                <td>M. Dossou</td>
                <td>Maison Calavi Électro</td>
                <td>195 000 F</td>
                <td>Retrait boutique</td>
                <td>Moov Money</td>
                <td><span class="pill p-w">En préparation</span></td>
                <td><span class="pill p-w">Bloqué</span></td>
                <td>⏳</td>
              </tr>
              <tr>
                <td><b>CMD-26-1042-B</b></td>
                <td>M. Dossou</td>
                <td>Wax d'Ouidah</td>
                <td>150 000 F</td>
                <td>Expédition gare routière</td>
                <td>Moov Money</td>
                <td><span class="pill p-i">Expédiée</span></td>
                <td><span class="pill p-w">Bloqué</span></td>
                <td>⏳</td>
              </tr>
              <tr>
                <td><b>CMD-26-1043-A</b></td>
                <td>K. Agbo</td>
                <td>Wax d'Ouidah</td>
                <td>84 000 F</td>
                <td>Livraison locale</td>
                <td>Celtiis Cash</td>
                <td><span class="pill p-b">Litige</span></td>
                <td><span class="pill p-b">Gelé</span></td>
                <td>✔</td>
              </tr>
              <tr>
                <td><b>CMD-26-1044-A</b></td>
                <td>S. Tokpa</td>
                <td>BâtiPlus Porto-Novo</td>
                <td>290 000 F</td>
                <td>Expédition gare routière</td>
                <td>Virement</td>
                <td><span class="pill p-i">Payée</span></td>
                <td><span class="pill p-w">Bloqué</span></td>
                <td>⏳</td>
              </tr>
              <tr>
                <td><b>CMD-26-1045-A</b></td>
                <td>R. Akpo</td>
                <td>Agro Zou Bohicon</td>
                <td>125 000 F</td>
                <td>Paiement à la livraison</td>
                <td>Cash</td>
                <td><span class="pill p-i">Payée</span></td>
                <td><span class="pill p-m">—</span></td>
                <td>⏳</td>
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
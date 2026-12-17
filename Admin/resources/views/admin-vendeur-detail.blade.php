<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dossier · Wax d'Ouidah · Planetech Admin</title>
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
    <a class="n on" href="{{ route('admin.vendeurs') }}"><i class="bi bi-shop"></i>Dossiers &amp; vendeurs<span class="bd">7</span></a>
    <a class="n" href="{{ route('admin.produits') }}"><i class="bi bi-box-seam"></i>Modération produits<span class="bd">12</span></a>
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
          <h3 class="fw-bold mb-0">Dossier · Wax d'Ouidah</h3>
          <small class="text-muted">Inscription gratuite déposée le 14/12/2026</small>
        </div>
        <div class="d-flex gap-2">
          <a class="btn btn-sm btn-o" href="{{ route('admin.vendeurs') }}">← Retour</a>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-lg-8">
          <div class="ca mb-3">
            <h6>Identité &amp; localisation</h6>
            <div class="row g-3">
              <div class="col-md-6"><small class="text-muted">Responsable</small><div class="fw-bold">Marie AGBO</div></div>
              <div class="col-md-6"><small class="text-muted">Boutique</small><div class="fw-bold">Wax d'Ouidah</div></div>
              <div class="col-md-6"><small class="text-muted">Téléphone</small><div class="fw-bold">+229 01 97 00 00 00</div></div>
              <div class="col-md-6"><small class="text-muted">E-mail</small><div class="fw-bold">contact@waxouidah.bj</div></div>
              <div class="col-md-6"><small class="text-muted">N° RCCM</small><div class="fw-bold">RB/OUI/24B0412</div></div>
              <div class="col-md-6"><small class="text-muted">N° IFU</small><div class="fw-bold">3202412345678</div></div>
              <div class="col-md-6"><small class="text-muted">Commune / Quartier</small><div class="fw-bold">Ouidah · Centre</div></div>
              <div class="col-md-6"><small class="text-muted">Repère visuel</small><div class="fw-bold">Derrière le marché Zobè</div></div>
              <div class="col-md-6"><small class="text-muted">Coordonnées GPS</small><div class="fw-bold">6.3629, 2.0851</div></div>
            </div>
          </div>
          <div class="ca mb-3">
            <h6>Pièces justificatives</h6>
            <div class="row g-3">
              <div class="col-md-4"><div class="doc"><div class="fs-1">📄</div><b>RCCM.pdf</b><br><small class="text-muted">téléversé</small><div class="mt-2"><a class="btn btn-sm btn-o" href="#">Ouvrir</a></div></div></div>
              <div class="col-md-4"><div class="doc"><div class="fs-1">🪪</div><b>Pièce d'identité.jpg</b><br><small class="text-muted">téléversé</small><div class="mt-2"><a class="btn btn-sm btn-o" href="#">Ouvrir</a></div></div></div>
              <div class="col-md-4"><div class="doc"><div class="fs-1">📑</div><b>Attestation IFU.pdf</b><br><small class="text-muted">téléversé</small><div class="mt-2"><a class="btn btn-sm btn-o" href="#">Ouvrir</a></div></div></div>
            </div>
          </div>
          <div class="ca">
            <h6>E-mail d'activation envoyé à la validation</h6>
            <div class="p-3 rounded" style="background:#F6F9F7">
              <b>Objet : Votre dossier Planetech est validé</b>
              <p class="mb-0 mt-2">Bonjour Marie, votre dossier est validé. Réglez les frais d'activation de <b>2 000 FCFA</b> depuis votre tableau de bord pour rendre votre boutique visible et vérifiée.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="ca mb-3">
            <h6>Décision</h6>
            <form>
              <div class="form-check mb-1"><input class="form-check-input" type="checkbox" id="k0"><label class="form-check-label" for="k0">Identité cohérente avec la pièce</label></div>
              <div class="form-check mb-1"><input class="form-check-input" type="checkbox" id="k1"><label class="form-check-label" for="k1">RCCM valide</label></div>
              <div class="form-check mb-1"><input class="form-check-input" type="checkbox" id="k2"><label class="form-check-label" for="k2">IFU valide</label></div>
              <div class="form-check mb-1"><input class="form-check-input" type="checkbox" id="k3"><label class="form-check-label" for="k3">Entrepôt et GPS vérifiés</label></div>
              <button type="submit" class="btn btn-g w-100 mt-3"><i class="bi bi-envelope-check"></i> Valider et envoyer l'e-mail</button>
            </form>
            <div class="mt-2">
              <details class="d-inline-block">
                <summary class="btn btn-sm btn-outline-danger">Rejeter le dossier</summary>
                <form class="mt-2" style="min-width:230px">
                  <textarea class="form-control mb-1" required placeholder="Motif du rejet (obligatoire)"></textarea>
                  <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                </form>
              </details>
            </div>
          </div>
          <div class="ca">
            <h6>Statut</h6>
            <div class="tl">
              <div><b>Compte créé</b><br><small class="text-muted">14/12 · gratuit</small></div>
              <div><b>Dossier déposé</b><br><small class="text-muted">14/12</small></div>
              <div><b>En examen</b> <span class="pill p-w">en cours</span></div>
              <div class="text-muted">E-mail de validation</div>
              <div class="text-muted">Paiement 2 000 F</div>
              <div class="text-muted">Boutique active et visible</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
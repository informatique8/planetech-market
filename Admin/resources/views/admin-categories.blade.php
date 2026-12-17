<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Catégories &amp; attributs dynamiques · Planetech Admin</title>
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
    <a class="n on" href="{{ route('admin.categories') }}"><i class="bi bi-diagram-3"></i>Catégories &amp; attributs</a>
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
          <h3 class="fw-bold mb-0">Catégories &amp; attributs dynamiques</h3>
          <small class="text-muted">Arborescence sur 3 à 4 niveaux et plus</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>
      <div class="row g-3">
        <div class="col-lg-8">
          <div class="ca tree">
            <ul class="ps-0 border-0">
              <li>
                <i class="bi bi-folder2-open text-success"></i> <b>Électronique</b> <small class="text-muted">niv. 1</small> <span class="pill p-i">Puissance (W), Résolution, Capacité batterie</span> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                <ul>
                  <li>
                    <i class="bi bi-folder2-open text-success"></i> <b>Caméras &amp; Surveillance</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                    <ul>
                      <li>
                        <i class="bi bi-folder2-open text-success"></i> <b>Caméras solaires</b> <small class="text-muted">niv. 3</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                        <ul>
                          <li><i class="bi bi-folder2-open text-success"></i> <b>Caméras solaires 4G</b> <small class="text-muted">niv. 4</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                        </ul>
                      </li>
                      <li><i class="bi bi-folder2-open text-success"></i> <b>Alarmes</b> <small class="text-muted">niv. 3</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                    </ul>
                  </li>
                  <li>
                    <i class="bi bi-folder2-open text-success"></i> <b>Téléphonie</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                    <ul>
                      <li><i class="bi bi-folder2-open text-success"></i> <b>Smartphones</b> <small class="text-muted">niv. 3</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                    </ul>
                  </li>
                </ul>
              </li>
              <li>
                <i class="bi bi-folder2-open text-success"></i> <b>Énergie solaire</b> <small class="text-muted">niv. 1</small> <span class="pill p-i">Puissance (W), Capacité batterie (Ah), Tension</span> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                <ul>
                  <li>
                    <i class="bi bi-folder2-open text-success"></i> <b>Panneaux &amp; kits</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                    <ul>
                      <li><i class="bi bi-folder2-open text-success"></i> <b>Kits 200W</b> <small class="text-muted">niv. 3</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                    </ul>
                  </li>
                  <li><i class="bi bi-folder2-open text-success"></i> <b>Onduleurs</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                </ul>
              </li>
              <li>
                <i class="bi bi-folder2-open text-success"></i> <b>Vêtements &amp; Textiles</b> <small class="text-muted">niv. 1</small> <span class="pill p-i">Tissu, Taille, Couleur, Longueur (yards)</span> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                <ul>
                  <li>
                    <i class="bi bi-folder2-open text-success"></i> <b>Pagnes</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                    <ul>
                      <li><i class="bi bi-folder2-open text-success"></i> <b>Wax</b> <small class="text-muted">niv. 3</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                    </ul>
                  </li>
                </ul>
              </li>
              <li>
                <i class="bi bi-folder2-open text-success"></i> <b>Matériaux de construction</b> <small class="text-muted">niv. 1</small> <span class="pill p-i">Dimensions, Poids, Norme</span> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                <ul>
                  <li><i class="bi bi-folder2-open text-success"></i> <b>Ciment</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                  <li><i class="bi bi-folder2-open text-success"></i> <b>Tôles</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                </ul>
              </li>
              <li>
                <i class="bi bi-folder2-open text-success"></i> <b>Agroalimentaire</b> <small class="text-muted">niv. 1</small> <span class="pill p-i">Poids (kg), Origine, Conditionnement</span> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                <ul>
                  <li>
                    <i class="bi bi-folder2-open text-success"></i> <b>Céréales</b> <small class="text-muted">niv. 2</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a>
                    <ul>
                      <li><i class="bi bi-folder2-open text-success"></i> <b>Gari</b> <small class="text-muted">niv. 3</small> <a class="small ms-2" href="#">+ sous-catégorie</a> <a class="small ms-1" href="#">modifier</a></li>
                    </ul>
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="ca">
            <h6>Ajouter une catégorie</h6>
            <form>
              <label class="form-label">Catégorie parente</label>
              <select class="form-select mb-2">
                <option>— Racine —</option>
                <option>Électronique</option>
                <option>Énergie solaire</option>
                <option>Vêtements &amp; Textiles</option>
                <option>Matériaux de construction</option>
                <option>Agroalimentaire</option>
              </select>
              <label class="form-label">Nom</label>
              <input class="form-control mb-2" required>
              <label class="form-label">Attributs (séparés par des virgules)</label>
              <textarea class="form-control mb-2" placeholder="Capacité batterie, Puissance…"></textarea>
              <button class="btn btn-g w-100">Créer</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
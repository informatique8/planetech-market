<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tableau de bord · Planetech Admin</title>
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
    <a class="n on" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i>Tableau de bord</a>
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
          <h3 class="fw-bold mb-0">Tableau de bord</h3>
          <small class="text-muted">Vue d'ensemble de la plateforme · Bénin</small>
        </div>
        <div class="d-flex gap-2">
          <a class="btn btn-sm btn-g" href="{{ route('admin.vendeurs') }}">Examiner les dossiers</a>
        </div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-graph-up-arrow"></i></div>
              <div><b>18 450 000 F</b><span>Ventes du mois (GMV)</span> <em>▲ 12 %</em></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-cash-coin"></i></div>
              <div><b>1 480 000 F</b><span>Revenus Planetech</span> <em>▲ 8 %</em></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-safe2"></i></div>
              <div><b>4 920 000 F</b><span>Fonds en séquestre</span></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-receipt"></i></div>
              <div><b>412</b><span>Commandes du mois</span></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-shop"></i></div>
              <div><b>34</b><span>Vendeurs actifs</span></div>
            </div>
          </div>
        </div>
        <div class="col-6 col-xl-4">
          <div class="ca">
            <div class="kp">
              <div class="ic"><i class="bi bi-people"></i></div>
              <div><b>2 860</b><span>Acheteurs inscrits</span></div>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-lg-8">
          <div class="ca">
            <h6>Ventes sur 12 semaines</h6>
            <div class="bars">
              <i style="height:38%" title="S1"></i>
              <i style="height:52%" title="S2"></i>
              <i style="height:46%" title="S3"></i>
              <i style="height:60%" title="S4"></i>
              <i style="height:68%" title="S5"></i>
              <i style="height:64%" title="S6"></i>
              <i style="height:78%" title="S7"></i>
              <i style="height:72%" title="S8"></i>
              <i style="height:88%" title="S9"></i>
              <i style="height:84%" title="S10"></i>
              <i style="height:95%" title="S11"></i>
              <i style="height:100%" title="S12"></i>
            </div>
            <div class="d-flex justify-content-between text-muted small mt-2">
              <span>S1</span><span>S6</span><span>S12</span>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="ca">
            <h6>Commissions par catégorie</h6>
            <div class="donut" style="background:conic-gradient(#0B6B45 0 38%,#2FA66F 38% 62%,#7BE0AC 62% 80%,#F2B705 80% 92%,#1D5FD0 92% 100%)"></div>
            <div class="small mt-3">
              <div>● Électroménager 38 %</div>
              <div>● Énergie solaire 24 %</div>
              <div>● Téléphonie 18 %</div>
              <div>● Textiles 12 %</div>
              <div>● Autres 8 %</div>
            </div>
          </div>
        </div>
      </div>
      <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
          <a href="{{ route('admin.vendeurs') }}" class="ca d-block text-decoration-none text-reset">
            <div class="fs-2 fw-bold text-success">7</div>
            <div>Dossiers vendeurs</div>
            <small class="text-muted">à valider</small>
          </a>
        </div>
        <div class="col-6 col-lg-3">
          <a href="{{ route('admin.produits') }}" class="ca d-block text-decoration-none text-reset">
            <div class="fs-2 fw-bold text-success">12</div>
            <div>Produits</div>
            <small class="text-muted">à modérer</small>
          </a>
        </div>
        <div class="col-6 col-lg-3">
          <a href="{{ route('admin.retraits') }}" class="ca d-block text-decoration-none text-reset">
            <div class="fs-2 fw-bold text-success">5</div>
            <div>Retraits</div>
            <small class="text-muted">à valider</small>
          </a>
        </div>
        <div class="col-6 col-lg-3">
          <a href="{{ route('admin.litiges') }}" class="ca d-block text-decoration-none text-reset">
            <div class="fs-2 fw-bold text-success">3</div>
            <div>Litiges</div>
            <small class="text-muted">dont 1 sous 12 h</small>
          </a>
        </div>
      </div>
      <div class="row g-3">
        <div class="col-lg-6">
          <div class="ca">
            <h6>⚠ Vendeurs sous 3/5 (10 dernières ventes)</h6>
            <div class="table-responsive">
              <table class="tbl">
                <thead>
                  <tr>
                    <th>Vendeur</th>
                    <th>Note</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <span class="av">👗</span>
                        <span class="lh-sm"><b>Tissus Parakou</b><br><small class="text-muted">Parakou</small></span>
                      </div>
                    </td>
                    <td>2,4 / 5</td>
                    <td><a class="btn btn-sm btn-g" href="{{ route('admin.vendeurs') }}">Examiner</a></td>
                  </tr>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center gap-2">
                        <span class="av">🔌</span>
                        <span class="lh-sm"><b>Électro Express</b><br><small class="text-muted">Cotonou</small></span>
                      </div>
                    </td>
                    <td>2,8 / 5</td>
                    <td><a class="btn btn-sm btn-g" href="{{ route('admin.vendeurs') }}">Examiner</a></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <small class="text-muted">Examen obligatoire avant toute suspension.</small>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="ca">
            <h6>Activité récente</h6>
            <div class="tl">
              <div><b>Litige #103</b> ouvert · Endommagé<br><small class="text-muted">il y a 12 min</small></div>
              <div><b>Wax d'Ouidah</b> a déposé son dossier<br><small class="text-muted">il y a 1 h</small></div>
              <div><b>Retrait 150 000 F</b> demandé · SolarTech<br><small class="text-muted">il y a 3 h</small></div>
              <div><b>CMD-26-1041</b> livrée · OTP validé<br><small class="text-muted">hier</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
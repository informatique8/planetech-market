
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Devis & messages · Espace vendeur</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>
<body>
    <div class="shell">
        <aside class="sb">
            <a class="logo" href="{{ route('vendeur.dashboard') }}">Planetech<span>Vendeur</span></a>

            <h6>Pilotage</h6>
            <a class="n " href="{{ route('vendeur.dashboard') }}">
                <i class="bi bi-speedometer2"></i>Tableau de bord
            </a>
            <a class="n " href="{{ route('vendeur.commandes') }}">
                <i class="bi bi-receipt"></i>Commandes<span class="bd">6</span>
            </a>
            <a class="n on" href="{{ route('vendeur.devis') }}">
                <i class="bi bi-chat-dots"></i>Devis & messages<span class="bd">3</span>
            </a>

            <h6>Boutique</h6>
            <a class="n " href="{{ route('vendeur.catalogue') }}">
                <i class="bi bi-box-seam"></i>Catalogue produits
            </a>
            <a class="n " href="{{ route('vendeur.produit-edit') }}">
                <i class="bi bi-plus-square"></i>Ajouter un produit
            </a>
            <a class="n " href="{{ route('vendeur.logistique') }}">
                <i class="bi bi-truck"></i>Logistique
            </a>
            <a class="n " href="{{ route('vendeur.avis') }}">
                <i class="bi bi-star"></i>Avis & badge
            </a>

            <h6>Finance</h6>
            <a class="n " href="{{ route('vendeur.portefeuille') }}">
                <i class="bi bi-wallet2"></i>Portefeuille
            </a>
            <a class="n " href="{{ route('vendeur.litiges') }}">
                <i class="bi bi-shield-exclamation"></i>Litiges<span class="bd">1</span>
            </a>

            <h6>Compte</h6>
            <a class="n " href="{{ route('vendeur.profil') }}">
                <i class="bi bi-person-badge"></i>Profil & dossier légal
            </a>
            <a class="n mt-4" href="{{ route('vendeur.connexion') }}">
                <i class="bi bi-box-arrow-left"></i>Déconnexion
            </a>
        </aside>

        <div class="main">
            <div class="top">
                <form action="{{ route('vendeur.commandes') }}">
                    <input class="form-control" placeholder="Rechercher commande, produit, acheteur…">
                </form>

                <span class="ms-auto d-flex align-items-center gap-3">
                    <span class="d-none d-md-block">
                        <span class="pill p-ok">Boutique visible</span>
                        <span class="pill p-w">Or · Confiance</span>
                    </span>

                    <a href="{{ route('vendeur.devis') }}" class="position-relative text-dark fs-5">
                        <i class="bi bi-bell"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                    </a>

                    <span class="d-flex align-items-center gap-2">
                        <span class="av">☀️</span>
                        <span class="lh-1">
                            <b>SolarTech Cotonou</b><br>
                            <small class="text-muted">Cadjèhoun, Cotonou</small>
                        </span>
                    </span>
                </span>
            </div>

            <div class="content">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <h3 class="fw-bold mb-0">Devis & messages</h3>
                        <small class="text-muted">Négociez avec vos acheteurs et créez des devis sur-mesure</small>
                    </div>
                    <div class="d-flex gap-2"></div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-3">
                        <div class="ca">
                            <a class="ci on" href="#">
                                <span class="av">👤</span>
                                <span class="lh-sm">
                                    <b>S. Tokpa</b><br>
                                    <small class="text-muted">Prix pour 50 caméras ?</small>
                                </span>
                            </a>

                            <a class="ci " href="#">
                                <span class="av">👤</span>
                                <span class="lh-sm">
                                    <b>Atelier Zoé</b><br>
                                    <small class="text-muted">Livraison à Ouidah ?</small>
                                </span>
                            </a>

                            <a class="ci " href="#">
                                <span class="av">👤</span>
                                <span class="lh-sm">
                                    <b>M. Dossou</b><br>
                                    <small class="text-muted">Merci !</small>
                                </span>
                            </a>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ca">
                            <div class="p-2 rounded mb-3" style="background:var(--mint)">
                                📹 <b>Caméra solaire 4G 2K</b> · dès 54 000 F
                            </div>

                            <div style="height:260px;overflow:auto">
                                <div class="bb in">Bonjour, quel prix pour 50 caméras livrées à Parakou ?</div>
                                <div class="bb out">Bonjour ! Dès 50 unités : 54 000 F l'unité. Je vous prépare un devis.</div>
                                <div class="bb in">D'accord, merci.</div>
                            </div>

                            <form class="d-flex gap-2 mt-2">
                                <input class="form-control" placeholder="Écrire un message…">
                                <button class="btn btn-g">
                                    <i class="bi bi-send"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="ca">
                            <h6>Créer un devis sur-mesure</h6>

                            <form>
                                <label class="form-label">Produit</label>
                                <select class="form-select mb-2">
                                    <option>Caméra solaire 4G 2K</option>
                                </select>

                                <div class="row">
                                    <div class="col-6">
                                        <div class=" mb-3">
                                            <label class="form-label">Quantité</label>
                                            <input type="number" class="form-control" value="50" placeholder="50">
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class=" mb-3">
                                            <label class="form-label">Prix unitaire (F)</label>
                                            <input type="number" class="form-control" value="54000" placeholder="54000">
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class=" mb-3">
                                            <label class="form-label">Délai (jours)</label>
                                            <input type="number" class="form-control" value="5" placeholder="5">
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class=" mb-3">
                                            <label class="form-label">Valable (jours)</label>
                                            <input type="number" class="form-control" value="7" placeholder="7">
                                        </div>
                                    </div>
                                </div>

                                <button class="btn btn-g w-100">Envoyer le devis</button>
                            </form>

                            <small class="text-muted d-block mt-2">Accepté par l'acheteur, il devient une commande au prix négocié.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Litiges · Espace vendeur</title>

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
            <a class="n " href="{{ route('vendeur.devis') }}">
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
            <a class="n on" href="{{ route('vendeur.litiges') }}">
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
                        <h3 class="fw-bold mb-0">Litiges</h3>
                        <small class="text-muted">Fonds gelés · vous disposez de 48 h pour répondre avec vos preuves</small>
                    </div>
                    <div class="d-flex gap-2"></div>
                </div>

                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="ca">
                            <div class="d-flex justify-content-between">
                                <h6>Litige #102 · Colis vide ou non conforme</h6>
                                <span class="pill p-w">Réponse sous 31 h</span>
                            </div>

                            <p class="text-muted">M. Dossou · 65 000 F gelés · Caméra solaire 4G</p>

                            <div class="prog mb-3">
                                <i style="width:35%"></i>
                            </div>

                            <div class="bb in">
                                <small class="text-muted">Acheteur</small><br>
                                Le colis ne contenait que l'emballage.
                            </div>

                            <form class="mt-3">
                                <textarea class="form-control mb-2" rows="3" required placeholder="Votre réponse (obligatoire)"></textarea>

                                <label class="form-label small">Preuves : photos de départ, reçu de gare, vidéo d'emballage</label>
                                <input type="file" class="form-control mb-3" multiple>

                                <button class="btn btn-g">Envoyer ma réponse</button>
                            </form>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ca">
                            <h6>Litige #099 · décidé</h6>

                            <p class="mb-1">
                                <span class="pill p-b">Acheteur remboursé</span>
                            </p>

                            <p class="small text-muted">Motif de l'admin : preuve de remise absente du reçu de gare.</p>

                            <details>
                                <summary class="btn btn-sm btn-outline-secondary">Demander un réexamen (1 fois)</summary>

                                <form class="mt-2">
                                    <textarea class="form-control mb-2" required placeholder="Nouveaux éléments"></textarea>
                                    <button class="btn btn-sm btn-g">Envoyer</button>
                                </form>
                            </details>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

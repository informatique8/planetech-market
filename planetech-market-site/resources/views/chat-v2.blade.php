<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Messagerie · Planetech Market</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
        <link href="assets/css/style.css" rel="stylesheet">
    </head>

    <body>
        <div class="promo">
            Prêts pour 2027 : jusqu'à -20 % sur plus de 5 000 produits
            <a href="catalogue.html">Profiter</a>
        </div>

        <header class="topbar">
            <div class="container">
                <div class="d-flex align-items-center gap-3 py-3 flex-wrap">
                    <a class="logo" href="index.html">
                        Planetech<span>Market</span>
                    </a>

                    <form class="sbox" action="catalogue.html">
                        <div class="input-group">
                            <input name="q" class="form-control" placeholder="Rechercher un produit, une marque, un SKU">

                            <label class="btn btn-outline-secondary mb-0" title="Recherche par image">
                                <i class="bi bi-camera"></i>
                                <input type="file" accept="image/*" hidden>
                            </label>

                            <label class="btn btn-outline-secondary mb-0" title="Recherche par fichier">
                                <i class="bi bi-file-earmark-text"></i>
                                <input type="file" hidden>
                            </label>

                            <button class="btn btn-or">
                                <i class="bi bi-search"></i>
                                Rechercher
                            </button>
                        </div>
                    </form>

                    <div class="d-flex align-items-center gap-3">
                        <span class="small d-none d-lg-block lh-1">
                            Livrer à<br>
                            <b>🇧🇯 BJ</b>
                        </span>

                        <span class="small d-none d-lg-block">
                            Français-XOF
                        </span>

                        <a href="chat-v1.html" class="hicon">
                            <i class="bi bi-chat-dots"></i>
                            Messages
                        </a>

                        <a href="panier.html" class="hicon">
                            <i class="bi bi-cart3"></i>
                            Panier
                        </a>

                        <a href="connexion.html" class="hicon">
                            <i class="bi bi-person-circle"></i>
                            Connexion
                        </a>

                        <a href="inscription.html" class="btn btn-or">
                            <i class="bi bi-person-plus-fill"></i>
                            Créer un compte
                        </a>
                    </div>
                </div>

                <nav class="nav2 d-flex gap-4 pb-1">
                    <a href="#categories">
                        <i class="bi bi-list"></i>
                        Toutes les catégories
                    </a>

                    <a href="boutiques.html">Boutiques vérifiées</a>
                    <a href="catalogue.html">Catalogue</a>

                    <span class="ms-auto d-none d-md-flex gap-4">
                        <a href="#">À propos</a>
                        <a href="#">Centre d'aide</a>
                    </span>
                </nav>
            </div>
        </header>

        <div class="cm" id="categories">
            <a href="#" class="cm-bg" aria-label="Fermer"></a>

            <div class="cm-box">
                <a href="#" class="cm-x">
                    <i class="bi bi-x-lg"></i>
                </a>

                <div class="cm-wrap">
                    <div class="cm-l">
                        <a href="#cp0">
                            <i class="bi bi-sun"></i>
                            <span>Énergie solaire & sécurité</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>

                        <a href="#cp1">
                            <i class="bi bi-plug"></i>
                            <span>Électroménager</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>

                        <a href="#cp2">
                            <i class="bi bi-bricks"></i>
                            <span>Matériaux de construction</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>

                        <a href="#cp3">
                            <i class="bi bi-scissors"></i>
                            <span>Textiles & pagnes</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>

                        <a href="#cp4">
                            <i class="bi bi-phone"></i>
                            <span>Téléphonie & informatique</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>

                        <a href="#cp5">
                            <i class="bi bi-basket"></i>
                            <span>Agroalimentaire</span>
                            <i class="bi bi-chevron-right"></i>
                        </a>
                    </div>

                    <div class="cm-r">
                        <div class="cp" id="cp0">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Énergie solaire & sécurité</h4>
                                <a href="catalogue-c0.html" class="small">Voir toute la catégorie</a>
                            </div>

                            <div class="g">
                                <a href="catalogue-c0-s0.html"><span>📹</span>Caméras solaires</a>
                                <a href="catalogue-c0-s1.html"><span>🔆</span>Panneaux</a>
                                <a href="catalogue-c0-s2.html"><span>🔋</span>Batteries</a>
                                <a href="catalogue-c0-s3.html"><span>💡</span>Lampadaires</a>
                                <a href="catalogue-c0-s4.html"><span>🔒</span>Alarmes</a>
                                <a href="catalogue-c0-s5.html"><span>📡</span>Onduleurs</a>
                                <a href="catalogue-c0.html"><span><i class="bi bi-grid"></i></span>Voir tout</a>
                            </div>
                        </div>

                        <div class="cp" id="cp1">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Électroménager</h4>
                                <a href="catalogue-c1.html" class="small">Voir toute la catégorie</a>
                            </div>

                            <div class="g">
                                <a href="catalogue-c1-s0.html"><span>🧊</span>Réfrigérateurs</a>
                                <a href="catalogue-c1-s1.html"><span>🌀</span>Ventilateurs</a>
                                <a href="catalogue-c1-s2.html"><span>🍳</span>Cuisinières</a>
                                <a href="catalogue-c1-s3.html"><span>📺</span>Téléviseurs</a>
                                <a href="catalogue-c1-s4.html"><span>🧺</span>Machines à laver</a>
                                <a href="catalogue-c1-s5.html"><span>❄️</span>Climatiseurs</a>
                                <a href="catalogue-c1.html"><span><i class="bi bi-grid"></i></span>Voir tout</a>
                            </div>
                        </div>

                        <div class="cp" id="cp2">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Matériaux de construction</h4>
                                <a href="catalogue-c2.html" class="small">Voir toute la catégorie</a>
                            </div>

                            <div class="g">
                                <a href="catalogue-c2-s0.html"><span>🧱</span>Ciment</a>
                                <a href="catalogue-c2-s1.html"><span>🔩</span>Fer à béton</a>
                                <a href="catalogue-c2-s2.html"><span>🚪</span>Portes</a>
                                <a href="catalogue-c2-s3.html"><span>🏠</span>Tôles</a>
                                <a href="catalogue-c2-s4.html"><span>🎨</span>Peinture</a>
                                <a href="catalogue-c2-s5.html"><span>🪵</span>Bois</a>
                                <a href="catalogue-c2.html"><span><i class="bi bi-grid"></i></span>Voir tout</a>
                            </div>
                        </div>

                        <div class="cp" id="cp3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Textiles & pagnes</h4>
                                <a href="catalogue-c3.html" class="small">Voir toute la catégorie</a>
                            </div>

                            <div class="g">
                                <a href="catalogue-c3-s0.html"><span>🧵</span>Pagnes Wax</a>
                                <a href="catalogue-c3-s1.html"><span>👗</span>Tissus</a>
                                <a href="catalogue-c3-s2.html"><span>🧢</span>Casquettes</a>
                                <a href="catalogue-c3-s3.html"><span>👕</span>Uniformes</a>
                                <a href="catalogue-c3-s4.html"><span>🪡</span>Couture</a>
                                <a href="catalogue-c3-s5.html"><span>🛍️</span>Friperie</a>
                                <a href="catalogue-c3.html"><span><i class="bi bi-grid"></i></span>Voir tout</a>
                            </div>
                        </div>

                        <div class="cp" id="cp4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Téléphonie & informatique</h4>
                                <a href="catalogue-c4.html" class="small">Voir toute la catégorie</a>
                            </div>

                            <div class="g">
                                <a href="catalogue-c4-s0.html"><span>📱</span>Smartphones</a>
                                <a href="catalogue-c4-s1.html"><span>💻</span>Ordinateurs</a>
                                <a href="catalogue-c4-s2.html"><span>🎧</span>Écouteurs</a>
                                <a href="catalogue-c4-s3.html"><span>🔌</span>Chargeurs</a>
                                <a href="catalogue-c4-s4.html"><span>🖨️</span>Imprimantes</a>
                                <a href="catalogue-c4-s5.html"><span>📶</span>Routeurs</a>
                                <a href="catalogue-c4.html"><span><i class="bi bi-grid"></i></span>Voir tout</a>
                            </div>
                        </div>

                        <div class="cp" id="cp5">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="fw-bold mb-0">Agroalimentaire</h4>
                                <a href="catalogue-c5.html" class="small">Voir toute la catégorie</a>
                            </div>

                            <div class="g">
                                <a href="catalogue-c5-s0.html"><span>🌾</span>Gari</a>
                                <a href="catalogue-c5-s1.html"><span>🌽</span>Maïs</a>
                                <a href="catalogue-c5-s2.html"><span>🥜</span>Arachides</a>
                                <a href="catalogue-c5-s3.html"><span>🌶️</span>Piment</a>
                                <a href="catalogue-c5-s4.html"><span>🥥</span>Huile de palme</a>
                                <a href="catalogue-c5-s5.html"><span>🐟</span>Poisson fumé</a>
                                <a href="catalogue-c5.html"><span><i class="bi bi-grid"></i></span>Voir tout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <main class="container mt-4">
            <h3 class="fw-bold mb-3">Messagerie</h3>

            <div class="chat">
                <aside class="box d-none d-md-block">
                    <a class="ci on" href="chat-v1.html">
                        <span class="avatar">🏬</span>
                        <span>
                            <b>SolarTech Cotonou</b><br>
                            <small class="meta">Cotonou · en ligne</small>
                        </span>
                    </a>

                    <a class="ci " href="chat-v2.html">
                        <span class="avatar">🏬</span>
                        <span>
                            <b>Maison Calavi Électro</b><br>
                            <small class="meta">Abomey-Calavi · en ligne</small>
                        </span>
                    </a>

                    <a class="ci " href="chat-v3.html">
                        <span class="avatar">🏬</span>
                        <span>
                            <b>BâtiPlus Porto-Novo</b><br>
                            <small class="meta">Porto-Novo · en ligne</small>
                        </span>
                    </a>

                    <a class="ci " href="chat-v4.html">
                        <span class="avatar">🏬</span>
                        <span>
                            <b>Wax d'Ouidah</b><br>
                            <small class="meta">Ouidah · en ligne</small>
                        </span>
                    </a>

                    <a class="ci " href="chat-v5.html">
                        <span class="avatar">🏬</span>
                        <span>
                            <b>Électro Parakou Pro</b><br>
                            <small class="meta">Parakou · en ligne</small>
                        </span>
                    </a>

                    <a class="ci " href="chat-v6.html">
                        <span class="avatar">🏬</span>
                        <span>
                            <b>Grossiste Bohicon Agro</b><br>
                            <small class="meta">Bohicon · en ligne</small>
                        </span>
                    </a>
                </aside>

                <section class="box">
                    <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
                        <span class="avatar">🏬</span>

                        <div class="flex-grow-1">
                            <b>SolarTech Cotonou</b>
                            <span class="vb vb-or">Confiance</span><br>
                            <small class="text-success">● En ligne</small>
                        </div>

                        <a href="boutique-v1.html" class="btn btn-sm btn-out-or">
                            Voir la boutique
                        </a>
                    </div>

                    <a href="produit-1.html" class="d-flex gap-3 align-items-center text-decoration-none text-reset my-3 p-2 rounded" style="background:var(--mint)">
                        <span style="font-size:2rem">📹</span>
                        <span>
                            <b>Caméra solaire 4G extérieure 2K</b><br>
                            <small>65 000 FCFA · MOQ 2</small>
                        </span>
                    </a>

                    <div class="msgs">
                        <div class="bb in">
                            Bonjour et bienvenue chez SolarTech Cotonou 👋 Comment puis-je vous aider ?
                        </div>

                        <div class="bb out">
                            Quel est le délai de livraison à Cotonou pour « Caméra solaire 4G extérieure 2K » ?
                        </div>

                        <div class="bb in">
                            Livraison sous 48 h à Cotonou, retrait en boutique possible (0 FCFA).
                        </div>

                        <div class="bb out">
                            Pouvez-vous faire un prix pour une commande en gros ?
                        </div>

                        <div class="bb in">
                            Oui, dès le palier suivant le prix baisse. Je vous prépare un devis.
                        </div>
                    </div>

                    <form class="d-flex gap-2 mt-3" action="chat-v2.html">
                        <label class="btn btn-outline-secondary mb-0">
                            <i class="bi bi-paperclip"></i>
                            <input type="file" hidden>
                        </label>

                        <input class="form-control fi" placeholder="Écrire un message…" required>

                        <button class="btn btn-or">
                            <i class="bi bi-send"></i>
                            Envoyer
                        </button>
                    </form>

                    <p class="meta mt-2 mb-0">
                        <i class="bi bi-shield-check"></i>
                        Restez sur Planetech : votre argent est bloqué jusqu'à la réception.
                    </p>
                </section>
            </div>
        </main>

        <footer class="mt-5 py-4">
            <div class="container small d-flex flex-wrap justify-content-between gap-3">
                <div>
                    <b class="text-white">Planetech Market</b><br>
                    Cotonou, Bénin
                </div>

                <div>
                    <a href="index.html">Accueil</a><br>
                    <a href="catalogue.html">Catalogue</a><br>
                    <a href="boutiques.html">Boutiques vérifiées</a><br>
                    <a href="panier.html">Panier</a>
                </div>

                <div>
                    <a href="connexion.html">Connexion</a><br>
                    <a href="inscription.html">Inscription gratuite</a>
                </div>

                <div>
                    Votre argent est bloqué<br>
                    jusqu'à la réception.
                </div>
            </div>
        </footer>
    </body>
</html>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Maison Calavi Électro · Planetech Market</title>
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
                    <a class="logo" href="index.html">Planetech<span>Market</span></a>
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
                            <button class="btn btn-or"><i class="bi bi-search"></i> Rechercher</button>
                        </div>
                    </form>
                    <div class="d-flex align-items-center gap-3">
                        <span class="small d-none d-lg-block lh-1">Livrer à<br><b>🇧🇯 BJ</b></span>
                        <span class="small d-none d-lg-block">Français-XOF</span>
                        <a href="chat-v1.html" class="hicon"><i class="bi bi-chat-dots"></i>Messages</a>
                        <a href="panier.html" class="hicon"><i class="bi bi-cart3"></i>Panier</a>
                        <a href="connexion.html" class="hicon"><i class="bi bi-person-circle"></i>Connexion</a>
                        <a href="inscription.html" class="btn btn-or"><i class="bi bi-person-plus-fill"></i> Créer un compte</a>
                    </div>
                </div>
                <nav class="nav2 d-flex gap-4 pb-1">
                    <a href="#categories"><i class="bi bi-list"></i> Toutes les catégories</a>
                    <a href="boutiques.html">Boutiques vérifiées</a>
                    <a href="catalogue.html">Catalogue</a>
                    <span class="ms-auto d-none d-md-flex gap-4">
                        <a href="#">À propos</a>
                        <a href="#">Centre d'aide</a>
                    </span>
                </nav>
            </div>
        </header>
        
        @include('partials.category-menu')
        
        <main class="container mt-4">
            <div class="hc mb-4 d-flex gap-3 flex-wrap align-items-center">
                <span class="avatar" style="width:72px;height:72px;font-size:2.4rem">🏬</span>
                <div class="flex-grow-1">
                    <h3 class="fw-bold mb-1">Maison Calavi Électro <span class="vb vb-bleu">Vérifié</span></h3>
                    <div class="meta"><i class="bi bi-geo-alt"></i> Abomey-Calavi, Godomey · Électroménager et téléphonie · ★ 4.5 · 5 ans sur Planetech</div>
                </div>
                <a href="boutiques.html" class="btn btn-out-or"><i class="bi bi-arrow-left"></i> Toutes les boutiques</a>
            </div>
            <h4 class="fw-bold mb-3">Produits de la boutique</h4>
            <div class="row g-3">
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-3.html">
                            <div class="ph" style="background:#E6EEFB">🧊</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-3.html" class="ttl">Réfrigérateur 250L double porte</a>
                            <div class="price">FCFA 175 000–195 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 451 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-4.html">
                            <div class="ph" style="background:#E6EEFB">🌀</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-4.html" class="ttl">Ventilateur sur pied 18 pouces</a>
                            <div class="price">FCFA 15 000–18 500</div>
                            <div class="meta mb-2">MOQ : 5 pièce(s) · 588 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-7.html">
                            <div class="ph" style="background:#E7E9F7">📱</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-7.html" class="ttl">Smartphone 6,5" 128 Go Dual SIM</a>
                            <div class="price">FCFA 80 000–89 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 999 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-14.html">
                            <div class="ph" style="background:#E7E9F7">💻</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-14.html" class="ttl">Ordinateur portable 15,6" Core i5</a>
                            <div class="price">FCFA 298 000–325 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 1958 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-20.html">
                            <div class="ph" style="background:#E7E9F7">🖨️</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-20.html" class="ttl">Imprimantes qualité premium</a>
                            <div class="price">FCFA 120 400–140 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 2780 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-27.html">
                            <div class="ph" style="background:#E7E9F7">🔌</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-27.html" class="ttl">Chargeurs économique</a>
                            <div class="price">FCFA 120 400–140 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 3739 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-30.html">
                            <div class="ph" style="background:#E6EEFB">🧊</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-30.html" class="ttl">Réfrigérateurs professionnel</a>
                            <div class="price">FCFA 137 600–160 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 4150 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-34.html">
                            <div class="ph" style="background:#E7E9F7">🎧</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-34.html" class="ttl">Écouteurs lot pro</a>
                            <div class="price">FCFA 120 400–140 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 4698 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-38.html">
                            <div class="ph" style="background:#E6EEFB">🧺</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-38.html" class="ttl">Machines à laver qualité premium</a>
                            <div class="price">FCFA 154 800–180 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 5246 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-41.html">
                            <div class="ph" style="background:#E7E9F7">💻</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-41.html" class="ttl">Ordinateurs import direct</a>
                            <div class="price">FCFA 120 400–140 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 5657 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-48.html">
                            <div class="ph" style="background:#E7E9F7">📱</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-48.html" class="ttl">Smartphones professionnel</a>
                            <div class="price">FCFA 120 400–140 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 6616 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card-p d-flex flex-column">
                        <a href="produit-49.html">
                            <div class="ph" style="background:#E7E9F7">📶</div>
                        </a>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <a href="produit-49.html" class="ttl">Routeurs grande capacité</a>
                            <div class="price">FCFA 60 200–70 000</div>
                            <div class="meta mb-2">MOQ : 1 pièce(s) · 6753 vendus</div>
                            <a class="sup" href="boutique-v2.html"><i class="bi bi-shop"></i> Maison Calavi Électro</a>
                            <div class="meta mb-3"><span class="vb vb-bleu">Vérifié</span> · 5 ans · Abomey-Calavi</div>
                            <div class="mt-auto d-grid gap-2">
                                <a class="btn btn-out-or btn-sm" href="panier.html"><i class="bi bi-cart-plus"></i> Ajouter au panier</a>
                                <a class="btn btn-mint btn-sm" href="chat-v2.html"><i class="bi bi-chat-dots"></i> Discuter avec le vendeur</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <footer class="mt-5 py-4">
            <div class="container small d-flex flex-wrap justify-content-between gap-3">
                <div><b class="text-white">Planetech Market</b><br>Cotonou, Bénin</div>
                <div>
                    <a href="index.html">Accueil</a>
                    <br>
                    <a href="catalogue.html">Catalogue</a>
                    <br>
                    <a href="boutiques.html">Boutiques vérifiées</a>
                    <br>
                    <a href="panier.html">Panier</a>
                </div>
                <div>
                    <a href="connexion.html">Connexion</a>
                    <br>
                    <a href="inscription.html">Inscription gratuite</a>
                </div>
                <div>Votre argent est bloqué<br>jusqu'à la réception.</div>
            </div>
        </footer>
    </body>
</html>

<footer class="ptm-footer mt-5 border-top border-secondary-subtle"
        style="background:#10211A !important;color:#A8B8B0 !important;border-radius:0 !important;">
    <div class="container-fluid page-fluid py-5">
        <div class="row g-4 small">
            <div class="col-12 col-md-4 col-lg-4">
                <div class="fw-bold fs-6 text-white mb-2">Planetech Market</div>
                <p class="mb-2" style="color:#A8B8B0 !important;">
                    Marketplace B2B &amp; B2C au Bénin — boutiques vérifiées, tarifs directs et suivi de commande.
                </p>
                <div class="d-inline-flex align-items-center gap-2" style="color:#A8B8B0 !important;">
                    <i class="bi bi-geo-alt-fill text-warning"></i>
                    <span>Cotonou, Bénin</span>
                </div>
            </div>

            <div class="col-6 col-md-3 col-lg-2">
                <div class="fw-semibold text-white mb-2 text-uppercase" style="font-size:.75rem;letter-spacing:.04em;">
                    Navigation
                </div>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('accueil') }}" class="text-decoration-none" style="color:#A8B8B0 !important;">Accueil</a></li>
                    <li><a href="{{ route('catalogue') }}" class="text-decoration-none" style="color:#A8B8B0 !important;">Catalogue</a></li>
                    <li><a href="{{ route('boutiques') }}" class="text-decoration-none" style="color:#A8B8B0 !important;">Boutiques vérifiées</a></li>
                    <li><a href="{{ route('panier') }}" class="text-decoration-none" style="color:#A8B8B0 !important;">Panier</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-2 col-lg-2">
                <div class="fw-semibold text-white mb-2 text-uppercase" style="font-size:.75rem;letter-spacing:.04em;">
                    Compte
                </div>
                <ul class="list-unstyled d-grid gap-2 mb-0">
                    <li><a href="{{ route('connexion') }}" class="text-decoration-none" style="color:#A8B8B0 !important;">Connexion</a></li>
                    <li><a href="{{ route('inscription') }}" class="text-decoration-none" style="color:#A8B8B0 !important;">Inscription gratuite</a></li>
                </ul>
            </div>

            <div class="col-12 col-md-3 col-lg-4">
                <div class="p-3 rounded-0 border border-secondary border-opacity-25"
                     style="background:rgba(0,0,0,.25) !important;border-radius:0 !important;">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-shield-lock-fill text-success fs-5 lh-1 mt-1"></i>
                        <div>
                            <div class="fw-semibold text-white mb-1">Paiement protégé</div>
                            <div style="color:#A8B8B0 !important;">
                                Votre argent est bloqué jusqu'à la réception et la validation de votre commande.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="border-secondary border-opacity-25 my-4">

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 small"
             style="color:#A8B8B0 !important;">
            <div>© {{ date('Y') }} Planetech Market · Tous droits réservés.</div>
            <div>FCFA (XOF) · Support Cotonou</div>
        </div>
    </div>
</footer>
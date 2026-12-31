@guest('acheteur')
<style>
    #fenetreConnexion { border:0; border-radius:18px; padding:0; width:min(900px,94vw); max-height:92vh }
    #fenetreConnexion::backdrop { background:rgba(0,0,0,.55) }
    .pan-vert { background:linear-gradient(160deg,#07271B,#0B6B45 60%,#2FA66F); color:#fff }
</style>

<dialog id="fenetreConnexion" aria-label="Connexion acheteur">
    <div class="row g-0">
        <div class="col-md-6 d-none d-md-flex flex-column justify-content-between p-4 pan-vert">
            <h4 class="fw-bold text-center">PlanetechMarket</h4>
            <div class="text-center" style="font-size:6rem">📦🛵</div>
            <div>
                <small>Achetez auprès de boutiques du Bénin avec</small>
                <h4 class="fw-bold">des vendeurs vérifiés et un échange direct</h4>
            </div>
        </div>

        <div class="col-md-6 p-4">
            <button type="button" class="btn-close float-end" aria-label="Fermer" onclick="this.closest('dialog').close()"></button>
            <h4 class="fw-bold mt-4 mb-3">Connectez-vous ou créez un compte</h4>
            <div class="alert alert-danger py-2" id="erreurAcheteur" hidden></div>

            <form id="formAcheteur" novalidate>
                @csrf
                <input type="email" name="email" class="form-control form-control-lg mb-3" placeholder="Saisissez votre e-mail" autocomplete="email" required>

                <fieldset data-etape="connexion" hidden disabled>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe" autocomplete="current-password">
                    <label class="form-check mb-3"><input type="checkbox" name="remember" value="1" class="form-check-input"> Se souvenir de moi</label>
                </fieldset>

                <fieldset data-etape="inscription" hidden disabled>
                    <div class="row g-2 mb-2">
                        <div class="col-6"><input name="prenom" class="form-control" placeholder="Prénom"></div>
                        <div class="col-6"><input name="nom" class="form-control" placeholder="Nom"></div>
                    </div>
                    <input type="tel" name="telephone" class="form-control mb-2" placeholder="Numéro de téléphone">
                    <input type="password" name="password" class="form-control mb-2" placeholder="Mot de passe (8 caractères min.)" autocomplete="new-password">
                    <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirmer le mot de passe" autocomplete="new-password">
                </fieldset>

                <button class="btn btn-or w-100 py-2 rounded-pill">Continuer</button>
            </form>

            <p class="small text-center mt-3 mb-0">Vous êtes vendeur ? <a href="{{ route('connexion') }}">Connexion vendeur</a></p>
        </div>
    </div>
</dialog>

<script>
(() => {
    const fenetre = document.getElementById('fenetreConnexion');
    const form = document.getElementById('formAcheteur');
    const erreur = document.getElementById('erreurAcheteur');
    let etape = 'email', destination = null;

    const afficher = (nom) => {
        etape = nom;
        form.querySelectorAll('[data-etape]').forEach((f) => f.hidden = f.disabled = f.dataset.etape !== nom);
        erreur.hidden = true;
    };

    document.addEventListener('click', (e) => {
    const lien = e.target.closest('a, button');
    if (!lien || lien.closest('.nav2') || fenetre.contains(lien)) return;

    const chat = lien.matches('a[href*="/chat"]');
    if (!chat && !lien.matches('[data-connexion]')) return;

    e.preventDefault();
    destination = chat ? lien.href : null;
    fenetre.showModal();
});

    form.email.addEventListener('input', () => { if (etape !== 'email') afficher('email'); });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const url = {
            email: @json(route('acheteur.verifier')),
            connexion: @json(route('acheteur.connexion')),
            inscription: @json(route('acheteur.inscription')),
        }[etape];

        try {
            const r = await fetch(url, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
            const data = await r.json();
            if (!r.ok) {
                erreur.textContent = r.status === 422 ? data.message.replace(/ \(and \d+ more errors?\)$/, '') : 'Réessayez après avoir actualisé la page.';
                erreur.hidden = false;
                return;
            }
            if (etape === 'email') return afficher(data.existe ? 'connexion' : 'inscription');
            destination ? location.assign(destination) : location.reload();
        } catch (x) {
            erreur.textContent = 'Connexion impossible. Réessayez.';
            erreur.hidden = false;
        }
    });

    if (new URLSearchParams(location.search).has('connexion')) fenetre.showModal();
})();
</script>
@endguest
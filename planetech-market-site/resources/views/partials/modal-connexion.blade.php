@guest
    @php session(['url.intended' => url()->current()]); @endphp

    <dialog id="fenetreConnexion" class="border-0 rounded-4 p-4 text-center" style="width:min(420px,92vw)">
        <button type="button" class="btn-close float-end" aria-label="Fermer" onclick="this.closest('dialog').close()"></button>
        <i class="bi bi-chat-dots text-success" style="font-size:2.5rem"></i>
        <h5 class="fw-bold mt-2">Connectez-vous pour discuter</h5>
        <a href="{{ route('connexion') }}" class="btn btn-or w-100 mb-2">Se connecter</a>
        <a href="{{ route('inscription') }}" class="btn btn-out-or w-100">S'inscrire</a>
    </dialog>

    <script>
    document.addEventListener('click', (e) => {
        const lien = e.target.closest('a[href*="/chat"]');
        if (!lien) return;
        e.preventDefault();
        document.getElementById('fenetreConnexion').showModal();
    });
    </script>
@endguest
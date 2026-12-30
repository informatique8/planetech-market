<div id="toast-panier" role="status" style="display:none;position:fixed;right:16px;bottom:16px;z-index:2000;max-width:90vw"
     class="bg-white border rounded-3 shadow p-3 align-items-center gap-2">
    <i class="bi fs-4"></i><span></span>
</div>

<script>
document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (!form.action.includes('/panier/ajouter/') || e.submitter?.name === 'acheter') return;
    e.preventDefault();

    const toast = document.getElementById('toast-panier');
    let ok = false, message = 'Ajout impossible. Actualisez la page.';

    try {
        const r = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
        const data = await r.json();
        ok = r.ok;
        if (ok || r.status === 422) message = data.message;
        if (ok) {
            document.querySelectorAll('.compteur-panier').forEach((c) => { c.textContent = data.total; c.hidden = false; });
        }
    } catch (erreur) {}

    toast.querySelector('i').className = 'bi fs-4 ' + (ok ? 'bi-check-circle-fill text-success' : 'bi-exclamation-circle-fill text-danger');
    toast.querySelector('span').textContent = message;
    toast.style.display = 'flex';
    clearTimeout(window.minuteurPanier);
    window.minuteurPanier = setTimeout(() => toast.style.display = 'none', 3000);
});
</script>
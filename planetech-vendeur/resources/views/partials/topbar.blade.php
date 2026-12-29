@php
    $vendeur = auth()->user();
    $visible = $vendeur && \App\Models\Boutique::where('user_id', $vendeur->id)->where('statut', 'actif')->exists();
@endphp

<div class="top">

    <form action="{{ route('vendeur.commandes') }}">
        <input class="form-control" name="q" placeholder="Rechercher commande, produit, acheteur…">
    </form>

    <span class="ms-auto d-flex align-items-center gap-3">

        <span class="d-none d-md-block">
            <span class="pill p-w">{{ $visible ? 'Boutique visible' : 'Boutique invisible' }}</span>
        </span>

        <a href="{{ route('vendeur.devis') }}" class="position-relative text-dark fs-5">
            <i class="bi bi-bell"></i>
        </a>

        <span class="d-flex align-items-center gap-2">
            <span class="av">☀️</span>
            <span class="lh-1">
                <b>{{ $vendeur?->name ?? 'Visiteur' }}</b><br>
                <small class="text-muted">Gérant(e) de la boutique</small>
            </span>
        </span>

    </span>

</div>

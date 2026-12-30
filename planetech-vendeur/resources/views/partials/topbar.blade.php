@php
    $vendeur = auth()->user();
    $visible = $vendeur && \App\Models\Boutique::where('user_id', $vendeur->id)->where('statut', 'actif')->exists();
    $unreadChatCount = $unreadChatCount ?? 0;
    if ($vendeur && ! isset($boutiqueIds)) {
        $boutiqueIds = \App\Models\Boutique::where('user_id', $vendeur->id)->pluck('id');
        if ($boutiqueIds->isNotEmpty()) {
            $unreadChatCount = \App\Models\Message::whereIn('conversation_id', function ($q) use ($boutiqueIds) {
                $q->select('id')->from('conversations')->whereIn('boutique_id', $boutiqueIds);
            })->where('sender_id', '!=', $vendeur->id)->whereNull('read_at')->count();
        }
    }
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
            @if($unreadChatCount > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.65rem;">
                    {{ $unreadChatCount }}
                </span>
            @endif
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
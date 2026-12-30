<style>
    /* Couleur du menu : change seulement cette valeur pour une autre nuance de vert */
    .shell .sb {
        --sb-bg: #065e26;
        background: var(--sb-bg);
        color: #fff;
    }

    /* Logo */
    .shell .sb .logo {
        color: #fff;
    }

    .shell .sb .logo span {
        color: #bbf7d0;
    }

    /* Titres de sections (Pilotage, Boutique, etc.) */
    .shell .sb h6 {
        color: rgba(255, 255, 255, .7);
    }

    /* Liens du menu */
    .shell .sb a.n {
        color: #fff;
    }

    .shell .sb a.n i {
        color: #fff;
    }

    .shell .sb a.n:hover {
        background: rgba(255, 255, 255, .12);
        color: #fff;
    }

    /* Page active */
    .shell .sb a.n.on {
        background: rgba(255, 255, 255, .22);
        color: #fff;
        font-weight: 700;
    }

    /* Pastilles de compteur */
    .shell .sb .bd {
        background: #ef4444;
        color: #fff;
    }

    @media (min-width: 992px) {
        .shell .sb {
            position: fixed;
            top: 0;
            left: 0;
            width: 272px;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .shell .main {
            grid-column: 2;
        }
    }
</style>

@php
    $unreadChatCount = 0;
    if (auth()->check()) {
        $boutiqueIds = \App\Models\Boutique::where('user_id', auth()->id())->pluck('id');
        if ($boutiqueIds->isNotEmpty()) {
            $unreadChatCount = \App\Models\Message::whereIn('conversation_id', function ($q) use ($boutiqueIds) {
                $q->select('id')->from('conversations')->whereIn('boutique_id', $boutiqueIds);
            })->where('sender_id', '!=', auth()->id())->whereNull('read_at')->count();
        }
    }
@endphp

<aside class="sb">

    <a class="logo" href="{{ route('vendeur.dashboard') }}">Planetech<span>Vendeur</span></a>

    <h6>Pilotage</h6>
    <a class="n {{ request()->routeIs('vendeur.activation') ? 'on' : '' }}" href="{{ route('vendeur.activation') }}">
        <i class="bi bi-person-check"></i>Activation de compte
    </a>
    <a class="n {{ request()->routeIs('vendeur.dashboard') ? 'on' : '' }}" href="{{ route('vendeur.dashboard') }}">
        <i class="bi bi-speedometer2"></i>Tableau de bord
    </a>
    <a class="n {{ request()->routeIs('vendeur.commandes', 'vendeur.commande-detail') ? 'on' : '' }}" href="{{ route('vendeur.commandes') }}">
        <i class="bi bi-receipt"></i>Commandes @if ($n = \App\Models\Commande::where('vendeur_id', auth()->id())->where('statut', 'nouvelle')->count())<span class="bd">{{ $n }}</span>@endif
    </a>
    <a class="n {{ request()->routeIs('vendeur.devis') ? 'on' : '' }}" href="{{ route('vendeur.devis') }}">
        <i class="bi bi-chat-dots"></i>Devis & messages @if($unreadChatCount > 0)<span class="bd">{{ $unreadChatCount }}</span>@endif
    </a>

    <h6>Boutique</h6>
    <a class="n {{ request()->routeIs('vendeur.catalogue') ? 'on' : '' }}" href="{{ route('vendeur.catalogue') }}">
        <i class="bi bi-box-seam"></i>Catalogue produits
    </a>
    <a class="n {{ request()->routeIs('vendeur.produit-edit') ? 'on' : '' }}" href="{{ route('vendeur.produit-edit') }}">
        <i class="bi bi-plus-square"></i>Ajouter un produit
    </a>
    <a class="n {{ request()->routeIs('vendeur.logistique') ? 'on' : '' }}" href="{{ route('vendeur.logistique') }}">
        <i class="bi bi-truck"></i>Logistique
    </a>
    <a class="n {{ request()->routeIs('vendeur.avis') ? 'on' : '' }}" href="{{ route('vendeur.avis') }}">
        <i class="bi bi-star"></i>Avis & badge
    </a>

    <h6>Finance</h6>
    <a class="n {{ request()->routeIs('vendeur.portefeuille') ? 'on' : '' }}" href="{{ route('vendeur.portefeuille') }}">
        <i class="bi bi-wallet2"></i>Portefeuille
    </a>
    <a class="n {{ request()->routeIs('vendeur.litiges') ? 'on' : '' }}" href="{{ route('vendeur.litiges') }}">
        <i class="bi bi-shield-exclamation"></i>Litiges<span class="bd">1</span>
    </a>

    <h6>Compte</h6>
    <a class="n {{ request()->routeIs('vendeur.profil') ? 'on' : '' }}" href="{{ route('vendeur.profil') }}">
        <i class="bi bi-person-badge"></i>Profil & dossier légal
    </a>
    <a class="n mt-4" href="{{ route('vendeur.connexion') }}">
        <i class="bi bi-box-arrow-left"></i>Déconnexion
    </a>

</aside>
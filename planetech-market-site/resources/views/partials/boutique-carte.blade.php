<div class="col-12 col-md-6 col-lg-4 min-w-0">
    <div class="hc h-100 d-flex flex-column min-w-0">
        <div class="d-flex gap-3 align-items-center mb-3 min-w-0">
            <img src="{{ \App\Models\Boutique::fichier($b->logo) }}"
                 alt="{{ $b->nom }}"
                 class="rounded-circle flex-shrink-0"
                 style="width:56px;height:56px;object-fit:cover">
            <div class="min-w-0">
                <b class="d-block text-truncate">{{ $b->nom }}</b>
                <span class="vb vb-bleu">Vérifié</span>
            </div>
        </div>

        <div class="meta mb-1 text-truncate">
            <i class="bi bi-geo-alt"></i> {{ $b->commune }} · BJ
        </div>
        <div class="meta mb-1 text-truncate" title="{{ $b->adresse }}">
            <i class="bi bi-shop-window"></i> {{ $b->adresse }}
        </div>
        <div class="meta mb-1 text-truncate" title="{{ $b->repere }}">
            <i class="bi bi-signpost-2"></i> {{ $b->repere }}
        </div>
        <div class="meta mb-1">
            @include('partials.etoiles') · {{ $b->anciennete() }}
        </div>
        <div class="meta mb-2">
            {{ $b->categories() ? $b->categories() . ' · ' : '' }}{{ $b->produits->count() }} produit(s)
        </div>

        @if ($b->presentation)
            <p class="meta mb-3">{{ \Illuminate\Support\Str::limit($b->presentation, 100) }}</p>
        @endif

        <div class="row g-2 mb-3">
            @foreach ($b->produits->map(fn ($p) => \App\Models\Boutique::image($p))->filter()->take(3) as $img)
                <div class="col-4 min-w-0">
                    <span class="st d-flex align-items-center justify-content-center py-2 px-1 h-100" style="background:#E2F3EA">
                        <img src="{{ $img }}" alt="" class="w-100" style="height:45px;object-fit:contain">
                    </span>
                </div>
            @endforeach
        </div>

        <a class="btn btn-or w-100 mt-auto" href="{{ route('boutique', $b) }}">
            <i class="bi bi-shop"></i> Visiter la boutique
        </a>
    </div>
</div>
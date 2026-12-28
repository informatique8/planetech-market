<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>Catalogue general. Électro · Planetech Market</title>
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

        @include('partials.header')
        
        @include('partials.category-menu')
    
<main class="container mt-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h3 class="fw-bold mb-1">Catalogue général</h3>
            <p class="text-muted mb-0">Découvrez nos produits disponibles.</p>
        </div>
        <span class="badge bg-light text-dark">
            {{ $products->count() }} produit(s)
        </span>
    </div>

    <div class="mb-3">
    @forelse($categories as $category)
        <a class="btn btn-sm btn-out-or me-1 mb-1" href="{{ url('/catalogue-c' . $loop->index) }}">
            {{ $category->name }}
        </a>
    @empty
        <span class="text-danger">Aucune catégorie active dans la base.</span>
    @endforelse
</div>

    <div class="row g-3">
        @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card-p d-flex flex-column h-100">

                    <div class="ph" style="background:#E6EEFB">
                        @if(!empty($product->images) && isset($product->images[0]))
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::url($product->images[0]) }}"
                                alt="{{ $product->nom }}"
                                style="width:100%;height:100%;object-fit:cover;"
                            >
                        @else
                            <i class="bi bi-image"></i>
                        @endif
                    </div>

                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="ttl">{{ $product->nom }}</div>

                        @if($product->marque)
                            <div class="meta">{{ $product->marque }}</div>
                        @endif

                        <div class="price">
                            @if($product->prix_echantillon)
                                FCFA {{ number_format($product->prix_echantillon, 0, ',', ' ') }}
                                <small> (échantillon)</small>
                            @else
                                Prix sur demande
                            @endif
                        </div>

                        <div class="meta mb-3">
                            MOQ : {{ $product->moq ?? 1 }} pièce(s)
                        </div>

                        @if($product->categorie)
                            <div class="meta mb-2">
                                {{ $product->categorie }}
                            </div>
                        @endif

                        <div class="mt-auto">
                            <a href="#" class="btn btn-out-or btn-sm w-100">
                                Consulter le produit
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-box-seam fs-1 text-muted"></i>
                    <h5 class="fw-bold mt-3">Aucun produit disponible</h5>
                    <p class="text-muted">
                        Les produits publiés apparaîtront ici.
                    </p>
                </div>
            </div>
        @endforelse
    </div>
</main>

        @include('partials.footer')
    </body>
</html>

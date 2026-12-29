@php
    $categoryIcons = [
        'bi-sun',
        'bi-plug',
        'bi-bricks',
        'bi-scissors',
        'bi-phone',
        'bi-basket',
    ];
    $categoriesList = $menuCategories ?? collect();
@endphp

<div class="cm" id="categories">
    <a href="#" class="cm-bg" aria-label="Fermer"></a>

    <div class="cm-box">
        <a href="#" class="cm-x" aria-label="Fermer le menu"><i class="bi bi-x-lg"></i></a>

        <div class="cm-wrap">
            <div class="cm-l">
                @forelse($categoriesList as $category)
                    <a href="#cp{{ $loop->index }}">
                        <i class="bi {{ $categoryIcons[$loop->index % count($categoryIcons)] }}"></i>
                        <span class="text-truncate">{{ $category->name }}</span>
                        <i class="bi bi-chevron-right ms-auto"></i>
                    </a>
                @empty
                    <div class="small text-muted p-3">Aucune catégorie disponible.</div>
                @endforelse
            </div>

            <div class="cm-r">
                @forelse($categoriesList as $category)
                    <div class="cp" id="cp{{ $loop->index }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <h4 class="fw-bold mb-0">{{ $category->name }}</h4>
                            <a href="{{ route('catalogue.categorie', $category->slug) }}" class="small text-nowrap">
                                Voir toute la catégorie
                            </a>
                        </div>

                        <div class="g row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-5 g-2 g-md-3">
                            @foreach($category->children as $subcategory)
                                @php
                                    $subSlug = $subcategory->slug ?: \Illuminate\Support\Str::slug($subcategory->name);
                                @endphp
                                <div class="col">
                                    <a href="{{ route('catalogue.attribute', [$category->slug, $subSlug]) }}"
                                       class="d-flex flex-column align-items-center text-center text-decoration-none h-100 p-2">
                                        <span class="d-grid place-items-center mb-2">
                                            @if($subcategory->image)
                                                <img
                                                    src="{{ asset('storage/' . $subcategory->image) }}"
                                                    alt="{{ $subcategory->name }}"
                                                    class="rounded-circle object-fit-cover"
                                                    style="width: 64px; height: 64px;"
                                                >
                                            @else
                                                <i class="bi bi-image fs-3"></i>
                                            @endif
                                        </span>
                                        <span class="small text-break">{{ $subcategory->name }}</span>
                                    </a>
                                </div>
                            @endforeach

                            <div class="col">
                                <a href="{{ route('catalogue.categorie', $category->slug) }}"
                                   class="d-flex flex-column align-items-center text-center text-decoration-none h-100 p-2">
                                    <span class="mb-2"><i class="bi bi-grid fs-3"></i></span>
                                    <span class="small">Voir tout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="small text-muted p-3">Aucune sous-catégorie à afficher.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
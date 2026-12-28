@php
    $categoryIcons = [
        'bi-sun',
        'bi-plug',
        'bi-bricks',
        'bi-scissors',
        'bi-phone',
        'bi-basket',
    ];
@endphp

<div class="cm" id="categories">
    <a href="#" class="cm-bg" aria-label="Fermer"></a>

    <div class="cm-box">
        <a href="#" class="cm-x"><i class="bi bi-x-lg"></i></a>

        <div class="cm-wrap">
            <div class="cm-l">
                @foreach($menuCategories as $category)
                    <a href="#cp{{ $loop->index }}">
                        <i class="bi {{ $categoryIcons[$loop->index % count($categoryIcons)] }}"></i>
                        <span>{{ $category->name }}</span>
                        <i class="bi bi-chevron-right"></i>
                    </a>
                @endforeach
            </div>

            <div class="cm-r">
                @foreach($menuCategories as $category)
                    <div class="cp" id="cp{{ $loop->index }}">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold mb-0">{{ $category->name }}</h4>
                            <a href="{{ url('/catalogue-c' . $loop->index) }}" class="small">
                                Voir toute la catégorie
                            </a>
                        </div>

                        <div class="g">
                            @foreach($category->children as $subcategory)
<<<<<<< HEAD
                                <a href="{{ url('/catalogue-c' . $loop->parent->index . '-s' . $loop->index) }}">
=======
                                @php
                                    $subSlug = $subcategory->slug ?: \Illuminate\Support\Str::slug($subcategory->name);
                                @endphp
                                <a href="{{ route('catalogue.attribute', [$category->slug, $subSlug]) }}">
>>>>>>> bbdd863 (feat: mise à jour planetech-market-site)
                                    <span>
                                        @if($subcategory->image)
                                            <img
                                                src="{{ asset('storage/' . $subcategory->image) }}"
                                                alt="{{ $subcategory->name }}"
                                                style="width: 80px; height: 80px; object-fit: cover; border-radius: 50%;"
                                            >
                                        @else
                                            <i class="bi bi-image"></i>
                                        @endif
                                    </span>
                                    {{ $subcategory->name }}
                                </a>
                            @endforeach

                            <a href="{{ url('/catalogue-c' . $loop->index) }}">
                                <span><i class="bi bi-grid"></i></span>
                                Voir tout
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
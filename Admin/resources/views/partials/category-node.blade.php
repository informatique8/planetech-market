@php
  $children = $node->relationLoaded('childrenRecursive')
      ? $node->childrenRecursive
      : $node->children;

  $visualAttrs = $node->relationLoaded('visualAttributes')
      ? $node->visualAttributes
      : collect();
@endphp

<li class="mb-2">
  <div class="d-flex align-items-center gap-2 flex-wrap">
    @if($node->image_url)
      <img
        src="{{ $node->image_url }}"
        alt="{{ $node->name }}"
        class="rounded-circle border object-fit-cover flex-shrink-0"
        style="width: 34px; height: 34px;"
      >
    @else
      <span
        class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border text-success flex-shrink-0"
        style="width: 34px; height: 34px;"
      >
        <i class="bi bi-folder2-open"></i>
      </span>
    @endif

    <b>{{ $node->name }}</b>
    <small class="text-muted">niv. {{ $node->level }}</small>

    @if($visualAttrs->isNotEmpty())
      <span class="d-inline-flex align-items-center gap-1 flex-wrap ms-1">
        @foreach($visualAttrs as $attr)
          <span class="badge rounded-pill bg-light text-dark border d-inline-flex align-items-center gap-1 px-2 py-1">
            @if($attr->image_url)
              <img
                src="{{ $attr->image_url }}"
                alt="{{ $attr->name }}"
                class="rounded-circle object-fit-cover"
                style="width: 18px; height: 18px;"
              >
            @endif
            <span>{{ $attr->name }}</span>
            <form
              action="{{ route('admin.sous_categories.attributes.destroy', $attr) }}"
              method="POST"
              class="d-inline ms-1"
              onsubmit="return confirm('Supprimer cet attribut ?');"
            >
              @csrf
              @method('DELETE')
              <button
                type="submit"
                class="btn-close"
                style="font-size: 0.55rem;"
                aria-label="Supprimer {{ $attr->name }}"
              ></button>
            </form>
          </span>
        @endforeach
      </span>
    @elseif(!empty($node->attributes))
      <span class="pill p-i">{{ implode(', ', $node->attributes) }}</span>
    @endif

    <a class="small ms-1" href="{{ route('admin.sous_categories', ['edit' => $node->id]) }}">modifier</a>

    @if($children->isEmpty())
      <form
        action="{{ route('admin.sous_categories.destroy', $node) }}"
        method="POST"
        class="d-inline"
        onsubmit="return confirm('Supprimer cette sous-catégorie ?');"
      >
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-link btn-sm text-danger p-0 ms-1 align-baseline">supprimer</button>
      </form>
    @endif
  </div>

  @if($children->isNotEmpty())
    <ul class="mt-2">
      @foreach($children as $child)
        @include('partials.category-node', ['node' => $child])
      @endforeach
    </ul>
  @endif
</li>
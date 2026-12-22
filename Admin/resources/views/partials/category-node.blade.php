<li class="mb-2">
  <span class="d-inline-flex align-items-center gap-2 flex-wrap">
    @if($node->image_url)
      <img
        src="{{ $node->image_url }}"
        alt="{{ $node->name }}"
        class="rounded-circle border object-fit-cover"
        style="width: 34px; height: 34px;"
      >
    @else
      <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-light border text-success" style="width: 34px; height: 34px;">
        <i class="bi bi-folder2-open"></i>
      </span>
    @endif

    <b>{{ $node->name }}</b>
    <small class="text-muted">niv. {{ $node->level }}</small>

    @if(!empty($node->attributes))
      <span class="pill p-i">{{ implode(', ', $node->attributes) }}</span>
    @endif

    <a class="small ms-1" href="{{ route('admin.sous_categories', ['edit' => $node->id]) }}">modifier</a>

    @if($node->childrenRecursive->isEmpty())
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
  </span>

  @if($node->childrenRecursive->isNotEmpty())
    <ul class="mt-2">
      @foreach($node->childrenRecursive as $child)
        @include('partials.category-node', ['node' => $child])
      @endforeach
    </ul>
  @endif
</li>
<div class="top">
  <form action="{{ route('admin.vendeurs') }}" method="GET">
    <input
      type="search"
      name="q"
      value="{{ request('q') }}"
      class="form-control"
      placeholder="Rechercher vendeur, commande, litige…">
  </form>

  <span class="ms-auto d-flex align-items-center gap-3">
    <a href="{{ route('admin.litiges') }}" class="position-relative text-dark fs-5" title="Litiges en attente">
      <i class="bi bi-bell"></i>
      @php($litigesCount = $litigesEnAttente ?? 0)
      @if ($litigesCount > 0)
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
          {{ $litigesCount }}
        </span>
      @endif
    </a>

    @php($adminUser = auth()->user())
    <span class="d-flex align-items-center gap-2">
      <span class="av">🛡️</span>
      <span class="lh-1">
        <b>{{ $adminUser?->name ?? 'Super Admin' }}</b><br>
        <small class="text-muted">{{ $adminUser?->email ?? 'Planetech' }}</small>
      </span>
    </span>

    <form action="{{ route('admin.deconnexion') }}" method="POST" class="d-inline">
      @csrf
      <button type="submit" class="btn btn-sm btn-outline-secondary" title="Se déconnecter">
        <i class="bi bi-box-arrow-right"></i>
      </button>
    </form>
  </span>
</div>
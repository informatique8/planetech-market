<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Avis vérifiés · Planetech Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
  @include('aside')
  <div class="main">
    @include('entete')

    <div class="content">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
          <h3 class="fw-bold mb-0">Avis vérifiés</h3>
          <small class="text-muted">Avis enregistrés sur les boutiques ({{ $stats['total'] }} total · {{ $stats['visibles'] }} visibles · {{ $stats['masques'] }} masqués).</small>
        </div>
        <div class="d-flex gap-2">
          <a href="{{ route('admin.avis') }}" class="btn btn-sm {{ $filtre === '' ? 'btn-dark' : 'btn-outline-dark' }}">Tous</a>
          <a href="{{ route('admin.avis', ['statut' => 'visibles']) }}" class="btn btn-sm {{ $filtre === 'visibles' ? 'btn-dark' : 'btn-outline-dark' }}">Visibles</a>
          <a href="{{ route('admin.avis', ['statut' => 'masques']) }}" class="btn btn-sm {{ $filtre === 'masques' ? 'btn-dark' : 'btn-outline-dark' }}">Masqués</a>
        </div>
      </div>

      @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="ca">
        <div class="table-responsive">
          <table class="tbl">
            <thead>
              <tr>
                <th>Auteur</th>
                <th>Boutique</th>
                <th>Note</th>
                <th>Commentaire</th>
                <th>Statut</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($avisList as $avis)
                @php
                  $note = max(0, min(5, (int) $avis->note));
                @endphp
                <tr>
                  <td>
                    <b>{{ $avis->nom ?: $avis->visiteur }}</b>
                    @if ($avis->nom)
                      <br><small class="text-muted">{{ $avis->visiteur }}</small>
                    @endif
                  </td>
                  <td>{{ $avis->boutique?->nom ?? 'Boutique #' . $avis->boutique_id }}</td>
                  <td class="text-nowrap">{{ str_repeat('★', $note) . str_repeat('☆', 5 - $note) }}</td>
                  <td>
                    {{ $avis->commentaire ?: '—' }}
                    @if ($avis->est_masque && $avis->motif_masquage)
                      <br><small class="text-danger">Motif : {{ $avis->motif_masquage }}</small>
                    @endif
                  </td>
                  <td>
                    @if ($avis->est_masque)
                      <span class="pill p-b">Masqué</span>
                    @else
                      <span class="pill p-ok">Visible</span>
                    @endif
                  </td>
                  <td>
                    @if (! $avis->est_masque)
                      <details class="d-inline-block">
                        <summary class="btn btn-sm btn-outline-danger">Masquer</summary>
                        <form class="mt-2" style="min-width:230px" method="POST" action="{{ route('admin.avis.masquer', $avis) }}">
                          @csrf
                          @method('PATCH')
                          <textarea name="motif_masquage" class="form-control mb-1" required placeholder="Motif (contenu abusif)"></textarea>
                          <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                        </form>
                      </details>
                    @else
                      <form method="POST" action="{{ route('admin.avis.restaurer', $avis) }}" class="d-inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-outline-success">Restaurer</button>
                      </form>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">Aucun avis trouvé.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $avisList->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dossiers &amp; vendeurs · Planetech Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/css/admin.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
  @include('aside')
  <div class="main">
    <div class="top">
      <form action="{{ route('admin.vendeurs') }}" method="GET">
        @if($statut !== 'tous')
          <input type="hidden" name="statut" value="{{ $statut }}">
        @endif
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Rechercher vendeur, RCCM, IFU, commune…">
      </form>
      <span class="ms-auto d-flex align-items-center gap-3">
        <a href="{{ route('admin.litiges') }}" class="position-relative text-dark fs-5">
          <i class="bi bi-bell"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
        </a>
        <span class="d-flex align-items-center gap-2">
          <span class="av">🛡️</span>
          <span class="lh-1"><b>Super Admin</b><br><small class="text-muted">Planetech</small></span>
        </span>
      </span>
    </div>

    <div class="content">
      @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
      @endif

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
          <h3 class="fw-bold mb-0">Dossiers &amp; vendeurs</h3>
          <small class="text-muted">Validation des dossiers, activation, suspension</small>
        </div>
      </div>

      @php
        $filters = [
          'tous'               => 'Tous',
          'en_attente'         => 'À valider',
          'activation_a_payer' => 'Activation à payer',
          'actif'              => 'Actifs',
          'suspendu'           => 'Suspendus',
        ];
      @endphp

      <div class="d-flex gap-2 flex-wrap mb-3">
        @foreach($filters as $key => $label)
          <a href="{{ route('admin.vendeurs', array_filter(['statut' => $key === 'tous' ? null : $key, 'q' => $q ?: null])) }}"
             class="btn btn-sm {{ $statut === $key ? 'btn-g' : 'btn-o' }}">
            {{ $label }} ({{ $counts[$key] ?? 0 }})
          </a>
        @endforeach
      </div>

      <div class="ca">
        <div class="table-responsive">
          <table class="tbl">
            <thead>
              <tr>
                <th>Boutique</th>
                <th>Pièces</th>
                <th>Statut</th>
                <th>Note</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($boutiques as $boutique)
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <span class="av">
                        @if($boutique->logo)
                          <img src="{{ Storage::url($boutique->logo) }}" alt="{{ $boutique->nom }}" class="rounded-circle" style="width:32px;height:32px;object-fit:cover;">
                        @else
                          🏪
                        @endif
                      </span>
                      <span class="lh-sm">
                        <b>{{ $boutique->nom }}</b><br>
                        <small class="text-muted">{{ $boutique->commune }}</small>
                      </span>
                    </div>
                  </td>
                  <td>
                    @if($boutique->fichier_rccm)
                      <i class="bi bi-file-earmark-check text-success"></i>
                    @else
                      <i class="bi bi-file-earmark-x text-danger"></i>
                    @endif
                    RCCM ·
                    @if($boutique->fichier_ifu)
                      <i class="bi bi-file-earmark-check text-success"></i>
                    @else
                      <i class="bi bi-file-earmark-x text-danger"></i>
                    @endif
                    IFU ·
                    @if($boutique->fichier_identite)
                      <i class="bi bi-file-earmark-check text-success"></i>
                    @else
                      <i class="bi bi-file-earmark-x text-danger"></i>
                    @endif
                    CNI
                  </td>
                  <td>
                    <span class="{{ $boutique->statut_badge_class }}">{{ $boutique->statut_label }}</span>
                  </td>
                  <td>—</td>
                  <td>
                    <a class="btn btn-sm {{ $boutique->statut === 'en_attente' ? 'btn-g' : 'btn-o' }}"
                       href="{{ route('admin.vendeur.detail', ['boutique' => $boutique]) }}">
                      {{ $boutique->statut === 'en_attente' ? 'Examiner dossier' : 'Voir' }}
                    </a>

                    @if($boutique->statut === 'actif')
                      <details class="d-inline-block">
                        <summary class="btn btn-sm btn-outline-danger">Suspendre</summary>
                        <form class="mt-2" style="min-width:230px"
                              method="POST"
                              action="{{ route('admin.vendeur.suspendre', $boutique) }}">
                          @csrf
                          @method('PATCH')
                          <textarea name="motif_rejet" class="form-control mb-1" required placeholder="Motif de suspension"></textarea>
                          <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                        </form>
                      </details>
                    @endif
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">Aucun dossier boutique trouvé.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          {{ $boutiques->links() }}
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
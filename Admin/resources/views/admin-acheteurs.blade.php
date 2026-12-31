<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Acheteurs · Planetech Admin</title>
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
          <h3 class="fw-bold mb-0">Acheteurs</h3>
          <small class="text-muted">Comptes clients et entreprises ({{ $acheteurs->total() }})</small>
        </div>
        <div class="d-flex gap-2"></div>
      </div>

      <div class="ca">
        <div class="table-responsive">
          <table class="tbl">
            <thead>
              <tr>
                <th>Acheteur</th>
                <th>Ville</th>
                <th>Commandes &amp; boutiques</th>
                <th>Total dépensé</th>
                <th>Litiges</th>
                <th>Statut</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($acheteurs as $acheteur)
                @php
                  $statut = $acheteur->statut ?? 'actif';
                  $badgeClass = match ($statut) {
                    'actif' => 'p-ok',
                    'suspendu', 'bloque' => 'p-err',
                    default => 'p-warn',
                  };

                  $listeCmd = $commandesParAcheteur->get($acheteur->id, collect());
                  $nbCommandes = $listeCmd->count();
                  $totalDepense = (float) $listeCmd->sum('montant');
                @endphp
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <span class="av">👤</span>
                      <span class="lh-sm">
                        <b>{{ $acheteur->nom_complet }}</b><br>
                        <small class="text-muted">{{ $acheteur->telephone ?: $acheteur->email }}</small>
                      </span>
                    </div>
                  </td>
                  <td>{{ $acheteur->ville ?? $acheteur->commune ?? '—' }}</td>
                  <td>
                    <div class="fw-semibold mb-1">{{ $nbCommandes }} commande(s)</div>
                    @if ($listeCmd->isNotEmpty())
                      <ul class="list-unstyled mb-0 small">
                        @foreach ($listeCmd as $cmd)
                          <li class="text-nowrap">
                            <span class="text-muted">{{ $cmd['ref'] }}</span>
                            · <i class="bi bi-shop"></i> <b>{{ $cmd['boutique'] }}</b>
                            <span class="text-muted">({{ number_format($cmd['montant'], 0, ',', ' ') }} F)</span>
                          </li>
                        @endforeach
                      </ul>
                    @else
                      <span class="text-muted small">Aucune commande</span>
                    @endif
                  </td>
                  <td>{{ number_format($totalDepense, 0, ',', ' ') }} F</td>
                  <td>{{ (int) ($acheteur->litiges_count ?? 0) }}</td>
                  <td><span class="pill {{ $badgeClass }}">{{ ucfirst($statut) }}</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="6" class="text-center text-muted py-4">Aucun acheteur trouvé.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if ($acheteurs->hasPages())
          <div class="mt-3">
            {{ $acheteurs->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
</body>
</html>
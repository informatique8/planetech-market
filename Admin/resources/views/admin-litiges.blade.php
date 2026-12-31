@php
  $litigesList = $litiges ?? collect();
  $statutActif = request('statut', 'tous');
  $recherche = trim((string) request('q', ''));
  $boutiquesMap = $boutiquesParUserId ?? collect();
  $commandesMap = $commandesParId ?? collect();

  $filtres = [
    'tous' => 'Tous',
    'ouvert' => 'Ouverts',
    'reponse_vendeur' => 'Réponse vendeur',
    'a_arbitrer' => 'À arbitrer',
    'resolu' => 'Résolus',
  ];
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Litiges · Planetech Admin</title>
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
          <h3 class="fw-bold mb-0">Litiges</h3>
          <small class="text-muted">
            Argent gelé · vendeur : 48 h pour répondre · ouverture sous 7 jours
            ({{ method_exists($litigesList, 'total') ? $litigesList->total() : $litigesList->count() }})
          </small>
        </div>
        <form method="GET" action="{{ route('admin.litiges') }}" class="d-flex gap-2">
          @if ($statutActif !== 'tous')
            <input type="hidden" name="statut" value="{{ $statutActif }}">
          @endif
          <input type="search" name="q" value="{{ $recherche }}"
                 class="form-control form-control-sm" placeholder="N°, motif, client, boutique…">
          <button type="submit" class="btn btn-sm btn-g">Filtrer</button>
        </form>
      </div>

      <div class="d-flex gap-2 flex-wrap mb-3">
        @foreach ($filtres as $key => $label)
          <a href="{{ route('admin.litiges', array_filter(['statut' => $key !== 'tous' ? $key : null, 'q' => $recherche ?: null])) }}"
             class="btn btn-sm {{ $statutActif === $key ? 'btn-g' : 'btn-o' }}">
            {{ $label }}
          </a>
        @endforeach
      </div>

      <div class="ca">
        <div class="table-responsive">
          <table class="tbl">
            <thead>
              <tr>
                <th>N°</th>
                <th>Motif</th>
                <th>Acheteur</th>
                <th>Vendeur</th>
                <th>Montant gelé</th>
                <th>Délai vendeur</th>
                <th>Statut</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($litigesList as $litige)
                @php
                  $cmd = isset($litige->commande_id) ? $commandesMap->get($litige->commande_id) : null;

                  $motif = $litige->motif ?? $litige->raison ?? $litige->sujet ?? 'Non précisé';

                  $acheteurNom = $litige->acheteur_nom
                    ?? ($cmd ? trim(($cmd->prenom ?? '') . ' ' . ($cmd->nom ?? '')) : null)
                    ?? ($cmd->email ?? 'Client');

                  $vendeurId = $litige->vendeur_id ?? $cmd?->vendeur_id ?? null;
                  $vendeurNom = $litige->vendeur_nom ?? null;
                  if (!$vendeurNom && $vendeurId && $boutiquesMap->has($vendeurId)) {
                    $b = $boutiquesMap->get($vendeurId);
                    $vendeurNom = $b->nom ?? $b->nom_boutique ?? $b->raison_sociale ?? $b->enseigne ?? null;
                  }
                  $vendeurNom = $vendeurNom ?: 'Boutique non précisée';

                  $montant = (float) (
                    $litige->montant_gele
                    ?? $litige->montant
                    ?? ($cmd ? ((float) ($cmd->total_articles ?? 0) + (float) ($cmd->frais_livraison ?? 0)) : 0)
                  );

                  // Calcul du délai vendeur (48 h à partir de created_at si pas de colonne deadline dédiée)
                  $statutRaw = strtolower((string) ($litige->statut ?? 'ouvert'));
                  $estClos = str_contains($statutRaw, 'resolu') || str_contains($statutRaw, 'clot') || str_contains($statutRaw, 'ferm');
                  $delaiTexte = '—';
                  if ($estClos) {
                    $delaiTexte = 'Clos';
                  } elseif (!empty($litige->created_at)) {
                    $deadline = \Illuminate\Support\Carbon::parse($litige->created_at)->addHours(48);
                    $heuresRestantes = now()->diffInHours($deadline, false);
                    $delaiTexte = $heuresRestantes <= 0 ? 'Expiré' : $heuresRestantes . ' h';
                  }

                  [$statutLabel, $statutClass] = match (true) {
                    str_contains($statutRaw, 'arbitr') => ['À arbitrer', 'p-b'],
                    str_contains($statutRaw, 'repons') => ['Réponse vendeur', 'p-w'],
                    str_contains($statutRaw, 'resolu'), str_contains($statutRaw, 'clot') => ['Résolu', 'p-ok'],
                    $delaiTexte === 'Expiré' => ['À arbitrer', 'p-b'],
                    default => ['Ouvert', 'p-i'],
                  };
                @endphp
                <tr>
                  <td><b>#{{ $litige->id }}</b></td>
                  <td>{{ $motif }}</td>
                  <td>{{ $acheteurNom }}</td>
                  <td>{{ $vendeurNom }}</td>
                  <td>{{ number_format($montant, 0, ',', ' ') }} F</td>
                  <td>{{ $delaiTexte }}</td>
                  <td><span class="pill {{ $statutClass }}">{{ $statutLabel }}</span></td>
                  <td>
                    <a class="btn btn-sm btn-g" href="{{ route('admin.litige.detail', ['id' => $litige->id]) }}">
                      {{ $estClos ? 'Voir' : 'Arbitrer' }}
                    </a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center text-muted py-4">
                    Aucun litige en cours.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if (method_exists($litigesList, 'hasPages') && $litigesList->hasPages())
          <div class="mt-3">
            {{ $litigesList->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
</body>
</html>
@php
  $commandesList = $commandes ?? collect();
  $statutActif = request('statut', 'toutes');
  $recherche = trim((string) request('q', ''));
  $boutiquesMap = $boutiquesParUserId ?? collect();
  $lignesMap = $lignesBoutiquesParCommande ?? collect();

  $hasPaiementCol = \Illuminate\Support\Facades\Schema::hasTable('commandes')
    && \Illuminate\Support\Facades\Schema::hasColumn('commandes', 'mode_paiement');
  $hasSequestreCol = \Illuminate\Support\Facades\Schema::hasTable('commandes')
    && \Illuminate\Support\Facades\Schema::hasColumn('commandes', 'sequestre');
  $hasOtpCol = \Illuminate\Support\Facades\Schema::hasTable('commandes')
    && \Illuminate\Support\Facades\Schema::hasColumn('commandes', 'otp_verifie');

  $filtres = [
    'toutes' => 'Toutes',
    'payee' => 'Payées',
    'en_preparation' => 'En préparation',
    'expediee' => 'Expédiées',
    'livree' => 'Livrées',
    'litige' => 'En litige',
  ];
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Commandes &amp; sous-commandes · Planetech Admin</title>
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
          <h3 class="fw-bold mb-0">Commandes &amp; sous-commandes</h3>
          <small class="text-muted">
            Une sous-commande par vendeur, avec son OTP
            ({{ method_exists($commandesList, 'total') ? $commandesList->total() : $commandesList->count() }})
          </small>
        </div>
        <form method="GET" action="{{ route('admin.commandes') }}" class="d-flex gap-2">
          @if ($statutActif !== 'toutes')
            <input type="hidden" name="statut" value="{{ $statutActif }}">
          @endif
          <input type="search" name="q" value="{{ $recherche }}"
                 class="form-control form-control-sm" placeholder="Référence, client, boutique…">
          <button type="submit" class="btn btn-sm btn-g">Filtrer</button>
        </form>
      </div>

      <div class="d-flex gap-2 flex-wrap mb-3">
        @foreach ($filtres as $key => $label)
          <a href="{{ route('admin.commandes', array_filter(['statut' => $key !== 'toutes' ? $key : null, 'q' => $recherche ?: null])) }}"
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
                <th>Sous-commande</th>
                <th>Acheteur</th>
                <th>Vendeur</th>
                <th>Total</th>
                <th>Livraison</th>
                <th>Paiement</th>
                <th>Statut</th>
                <th>Séquestre</th>
                <th>OTP</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($commandesList as $cmd)
                @php
                  $acheteurNom = trim(($cmd->prenom ?? '') . ' ' . ($cmd->nom ?? '')) ?: ($cmd->email ?? 'Client');
                  $vendeurNom = null;

                  if (!empty($cmd->vendeur_id) && $boutiquesMap->has($cmd->vendeur_id)) {
                    $b = $boutiquesMap->get($cmd->vendeur_id);
                    $vendeurNom = $b->nom ?? $b->nom_boutique ?? $b->raison_sociale ?? null;
                  }

                  if (!$vendeurNom && $lignesMap->has($cmd->id)) {
                    $vendeurNom = collect($lignesMap->get($cmd->id))->filter()->unique()->implode(', ');
                  }

                  $vendeurNom = $vendeurNom ?: 'Boutique non précisée';
                  $totalCmd = (float) ($cmd->total_articles ?? 0) + (float) ($cmd->frais_livraison ?? 0);

                  $statutRaw = strtolower((string) ($cmd->statut ?? 'nouvelle'));
                  [$statutLabel, $statutClass] = match (true) {
                    str_contains($statutRaw, 'livr') => ['Livrée', 'p-ok'],
                    str_contains($statutRaw, 'prep') => ['En préparation', 'p-w'],
                    str_contains($statutRaw, 'exped') => ['Expédiée', 'p-i'],
                    str_contains($statutRaw, 'litige') => ['Litige', 'p-b'],
                    str_contains($statutRaw, 'pay') => ['Payée', 'p-i'],
                    default => [ucfirst($cmd->statut ?? 'Nouvelle'), 'p-m'],
                  };

                  $paiementLabel = $hasPaiementCol ? ($cmd->mode_paiement ?: '—') : '—';
                  $sequestreRaw = $hasSequestreCol ? strtolower((string) ($cmd->sequestre ?? '')) : '';
                  [$sequestreLabel, $sequestreClass] = match (true) {
                    $sequestreRaw === 'libere' || $statutClass === 'p-ok' => ['Libéré', 'p-ok'],
                    $sequestreRaw === 'gele' || $statutClass === 'p-b' => ['Gelé', 'p-b'],
                    $sequestreRaw === 'bloque' || in_array($statutClass, ['p-w', 'p-i'], true) => ['Bloqué', 'p-w'],
                    default => ['—', 'p-m'],
                  };

                  $otpOk = $hasOtpCol ? (bool) $cmd->otp_verifie : ($statutClass === 'p-ok');
                @endphp
                <tr>
                  <td><b>{{ $cmd->reference ?: ('#' . $cmd->id) }}</b></td>
                  <td>{{ $acheteurNom }}</td>
                  <td>{{ $vendeurNom }}</td>
                  <td>{{ number_format($totalCmd, 0, ',', ' ') }} F</td>
                  <td>{{ $cmd->mode_livraison ?: ($cmd->zone ?: '—') }}</td>
                  <td>{{ $paiementLabel }}</td>
                  <td><span class="pill {{ $statutClass }}">{{ $statutLabel }}</span></td>
                  <td><span class="pill {{ $sequestreClass }}">{{ $sequestreLabel }}</span></td>
                  <td>{{ $otpOk ? '✔' : '⏳' }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="9" class="text-center text-muted py-4">Aucune commande trouvée.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if (method_exists($commandesList, 'hasPages') && $commandesList->hasPages())
          <div class="mt-3">
            {{ $commandesList->links() }}
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
</body>
</html>
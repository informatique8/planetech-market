<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dossier · {{ $boutique->nom }} · Planetech Admin</title>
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
      <form action="{{ route('admin.vendeurs') }}" method="GET" class="w-100" style="max-width:420px">
        <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Rechercher vendeur, commande, litige…">
      </form>

      <div class="ms-auto d-flex align-items-center gap-3">
        <a href="{{ route('admin.litiges') }}" class="position-relative text-dark fs-5">
          <i class="bi bi-bell"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
        </a>
        <div class="d-flex align-items-center gap-2">
          <span class="av">🛡️</span>
          <span class="lh-1">
            <b>Super Admin</b><br>
            <small class="text-muted">Planetech</small>
          </span>
        </div>
      </div>
    </div>

    <div class="content">
      @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
          {{ session('status') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger" role="alert">
          {{ $errors->first() }}
        </div>
      @endif

      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
          <div class="d-flex align-items-center gap-2 flex-wrap">
            <h3 class="fw-bold mb-0">Dossier · {{ $boutique->nom }}</h3>
            <span class="{{ $boutique->statut_badge_class }}">{{ $boutique->statut_label }}</span>
          </div>
          <small class="text-muted">
            Inscription gratuite déposée le {{ optional($boutique->created_at)->format('d/m/Y') ?? '—' }}
          </small>
        </div>
        <a class="btn btn-sm btn-o" href="{{ route('admin.vendeurs') }}">← Retour à la liste</a>
      </div>

      <div class="row g-3 align-items-start">
        <div class="col-lg-8 d-flex flex-column gap-3">
          <div class="ca">
            <h6 class="mb-3">Identité &amp; localisation</h6>
            <div class="row g-3">
              <div class="col-sm-6">
                <small class="text-muted d-block">Responsable</small>
                <div class="fw-semibold">{{ $boutique->responsable }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">Boutique</small>
                <div class="fw-semibold">{{ $boutique->nom }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">Téléphone</small>
                <div class="fw-semibold">{{ $boutique->user?->phone ?? '—' }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">E-mail</small>
                <div class="fw-semibold text-break">{{ $boutique->user?->email ?? '—' }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">N° RCCM</small>
                <div class="fw-semibold">{{ $boutique->rccm }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">N° IFU</small>
                <div class="fw-semibold">{{ $boutique->ifu }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">Commune / Adresse</small>
                <div class="fw-semibold">{{ $boutique->commune }} · {{ $boutique->adresse }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">Repère visuel</small>
                <div class="fw-semibold">{{ $boutique->repere }}</div>
              </div>
              <div class="col-sm-6">
                <small class="text-muted d-block">Coordonnées GPS</small>
                <div class="fw-semibold">{{ $boutique->gps ?? '—' }}</div>
              </div>
            </div>
          </div>

          <div class="ca">
            <h6 class="mb-3">Pièces justificatives</h6>
            <div class="row g-3">
              @foreach($docs as $doc)
                <div class="col-md-4">
                  <div class="doc h-100 d-flex flex-column justify-content-between text-center">
                    <div>
                      <div class="fs-1">{{ $doc['icon'] }}</div>
                      <b class="d-block mt-1">{{ $doc['label'] }}</b>
                      <small class="text-muted d-block text-break">
                        {{ $doc['path'] ? basename($doc['path']) : 'manquant' }}
                      </small>
                    </div>
                    <div class="mt-3">
                      @if($doc['path'])
                        <a class="btn btn-sm btn-o w-100"
                           href="{{ route('admin.vendeur.fichier', ['boutique' => $boutique, 'type' => $doc['type']]) }}"
                           target="_blank" rel="noopener">
                          <i class="bi bi-box-arrow-up-right"></i> Ouvrir
                        </a>
                      @else
                        <span class="badge bg-secondary">Non fourni</span>
                      @endif
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="ca">
            <h6 class="mb-2">E-mail d'activation envoyé à la validation</h6>
            <div class="p-3 rounded" style="background:#F6F9F7">
              <div class="fw-semibold">Objet : Votre dossier Planetech est validé</div>
              <p class="mb-0 mt-2">
                Bonjour {{ $boutique->responsable }}, votre dossier est validé. Réglez les frais
                d'activation de <b>2 000 FCFA</b> depuis votre tableau de bord pour rendre votre
                boutique visible et vérifiée.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 d-flex flex-column gap-3">
          <div class="ca">
            <h6 class="mb-3">Décision</h6>

            @php
              $estDejaValide = in_array($boutique->statut, ['activation_a_payer', 'actif'], true);
            @endphp

            <form method="POST" action="{{ route('admin.vendeur.valider', $boutique) }}">
              @csrf
              <div class="d-flex flex-column gap-2">
                <div class="form-check m-0">
                  <input class="form-check-input" type="checkbox" name="check_identite" id="k0" required @disabled($estDejaValide)>
                  <label class="form-check-label" for="k0">Identité cohérente avec la pièce</label>
                </div>
                <div class="form-check m-0">
                  <input class="form-check-input" type="checkbox" name="check_rccm" id="k1" required @disabled($estDejaValide)>
                  <label class="form-check-label" for="k1">RCCM valide</label>
                </div>
                <div class="form-check m-0">
                  <input class="form-check-input" type="checkbox" name="check_ifu" id="k2" required @disabled($estDejaValide)>
                  <label class="form-check-label" for="k2">IFU valide</label>
                </div>
                <div class="form-check m-0">
                  <input class="form-check-input" type="checkbox" name="check_gps" id="k3" required @disabled($estDejaValide)>
                  <label class="form-check-label" for="k3">Entrepôt et GPS vérifiés</label>
                </div>
              </div>

              <button type="submit" class="btn btn-g w-100 mt-3" @disabled($estDejaValide)>
                <i class="bi bi-envelope-check"></i>
                {{ $estDejaValide ? 'Dossier déjà validé' : "Valider et envoyer l'e-mail" }}
              </button>
            </form>

            <hr class="my-3">

            <details @if($errors->has('motif_rejet') || old('motif_rejet')) open @endif>
              <summary class="btn btn-sm btn-outline-danger w-100">Rejeter le dossier</summary>
              <form class="mt-2" method="POST" action="{{ route('admin.vendeur.rejeter', $boutique) }}">
                @csrf
                <textarea name="motif_rejet" rows="3" class="form-control mb-2" required
                          placeholder="Motif du rejet (obligatoire)">{{ old('motif_rejet', $boutique->motif_rejet) }}</textarea>
                <button type="submit" class="btn btn-sm btn-danger w-100">Confirmer le rejet</button>
              </form>
            </details>

            @if($boutique->motif_rejet && in_array($boutique->statut, ['rejete', 'suspendu'], true))
              <div class="alert alert-warning mt-3 mb-0 small">
                <b>Motif enregistré :</b> {{ $boutique->motif_rejet }}
              </div>
            @endif
          </div>

          <div class="ca">
            <h6 class="mb-3">Statut</h6>
            <div class="tl">
              <div>
                <b>Compte créé</b><br>
                <small class="text-muted">{{ optional($boutique->created_at)->format('d/m') ?? '—' }} · gratuit</small>
              </div>
              <div>
                <b>Dossier déposé</b><br>
                <small class="text-muted">{{ optional($boutique->created_at)->format('d/m') ?? '—' }}</small>
              </div>
              <div>
                <b>Statut actuel</b>
                <span class="{{ $boutique->statut_badge_class }}">{{ $boutique->statut_label }}</span>
              </div>
              <div class="{{ $estDejaValide || $boutique->paye_le ? '' : 'text-muted' }}">
                E-mail de validation
              </div>
              <div class="{{ $boutique->paye_le || $boutique->statut === 'actif' ? '' : 'text-muted' }}">
                Paiement 2 000 F{{ $boutique->paye_le ? ' · ' . $boutique->paye_le->format('d/m') : '' }}
              </div>
              <div class="{{ $boutique->statut === 'actif' ? '' : 'text-muted' }}">
                Boutique active et visible
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
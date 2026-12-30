<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Avis & badge · Espace vendeur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;800&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/vendeur.css') }}" rel="stylesheet">
</head>
<body>
<div class="shell">
    @include('partials.sidebar')
    <div class="main">
        @include('partials.topbar')
        <div class="content">
            @if (session('succes'))
                <div class="alert alert-success">{{ session('succes') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif

            <div class="mb-4">
                <h3 class="fw-bold mb-0">Avis & badge</h3>
                <small class="text-muted">Avis laissés sur le site par les clients et visiteurs</small>
            </div>

            @php
                $moyenne = $avis->avg('note');
                $dix = $avis->take(10);
                // règle du badge Or : à adapter
                $badge = $boutique?->statut !== 'actif' ? 'gris' : ($avis->count() >= 10 && $moyenne >= 4.5 ? 'or' : 'bleu');
                $etoiles = fn ($n) => str_repeat('★', (int) $n) . str_repeat('☆', 5 - (int) $n);
            @endphp

            <div class="row g-3 mb-3">
                <div class="col-lg-4">
                    <div class="ca text-center">
                        <div class="display-4 fw-bold">{{ $moyenne ? number_format($moyenne, 1, ',', ' ') : '—' }}</div>
                        <div class="stars fs-4">{{ $etoiles(round($moyenne ?? 0)) }}</div>
                        <small class="text-muted">{{ $avis->count() }} avis</small>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="ca">
                        <h6>Progression des badges</h6>
                        <div class="d-flex gap-2 flex-wrap mb-3">
                            <span class="pill p-m">Gris · Nouveau{{ $badge === 'gris' ? ' (actuel)' : '' }}</span>
                            <span class="pill p-i">Bleu · Vérifié{{ $badge === 'bleu' ? ' (actuel)' : '' }}</span>
                            <span class="pill p-w">Or · Confiance{{ $badge === 'or' ? ' (actuel)' : '' }}</span>
                        </div>
                        <p class="small text-muted mb-1">Règle d'alerte : sous 3 / 5 sur les 10 derniers avis, l'administrateur examine votre compte avant toute suspension.</p>
                        @if ($dix->count() === 10 && $dix->avg('note') < 3)
                            <div class="alert alert-warning py-2 mb-1">Votre moyenne récente est sous 3 / 5.</div>
                        @endif
                        <div class="stars">10 derniers avis : {{ $dix->isEmpty() ? 'aucun' : $dix->map(fn ($a) => $etoiles($a->note))->implode(' ') }}</div>
                    </div>
                </div>
            </div>

            <div class="ca">
                <div class="table-responsive">
                    <table class="tbl">
                        <thead>
                            <tr><th>Auteur</th><th>Note</th><th>Commentaire</th><th>Date</th><th>Réponse</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($avis as $a)
                                <tr>
                                    <td>{{ $a->nom ?: 'Visiteur' }}</td>
                                    <td><span class="stars">{{ $etoiles($a->note) }}</span></td>
                                    <td>{{ $a->commentaire ?: '—' }}</td>
                                    <td>{{ $a->updated_at?->format('d/m/Y') }}</td>
                                    <td>
                                        @if ($a->reponse)
                                            <div class="small mb-1">{{ $a->reponse }}</div>
                                        @endif
                                        <details>
                                            <summary class="btn btn-sm btn-o">{{ $a->reponse ? 'Modifier' : 'Répondre' }}</summary>
                                            <form class="mt-2" method="POST" action="{{ route('vendeur.avis.repondre', $a->id) }}">
                                                @csrf
                                                <textarea name="reponse" class="form-control mb-1" maxlength="500" required>{{ $a->reponse }}</textarea>
                                                <button class="btn btn-sm btn-g">Publier</button>
                                            </form>
                                        </details>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted">Aucun avis pour le moment.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
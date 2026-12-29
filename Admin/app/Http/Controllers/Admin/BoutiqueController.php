<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BoutiqueDecisionMail;
use App\Models\Boutique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BoutiqueController extends Controller
{
    public function index(Request $request)
    {
        $statut = $request->query('statut', 'tous');
        $q = trim((string) $request->query('q', ''));

        $counts = [
            'tous'               => Boutique::count(),
            'en_attente'         => Boutique::where('statut', 'en_attente')->count(),
            'activation_a_payer' => Boutique::where('statut', 'activation_a_payer')->count(),
            'actif'              => Boutique::where('statut', 'actif')->count(),
            'suspendu'           => Boutique::where('statut', 'suspendu')->count(),
        ];

        $boutiques = Boutique::query()
            ->with('user')
            ->when($statut !== 'tous', fn ($query) => $query->where('statut', $statut))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nom', 'like', "%{$q}%")
                        ->orWhere('commune', 'like', "%{$q}%")
                        ->orWhere('responsable', 'like', "%{$q}%")
                        ->orWhere('rccm', 'like', "%{$q}%")
                        ->orWhere('ifu', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin-vendeurs', compact('boutiques', 'counts', 'statut', 'q'));
    }

    public function show(Boutique $boutique)
    {
        $boutique->load('user');

        $docs = [
            [
                'icon'  => '📄',
                'label' => 'RCCM',
                'type'  => 'rccm',
                'path'  => $boutique->fichier_rccm,
            ],
            [
                'icon'  => '🪪',
                'label' => "Pièce d'identité",
                'type'  => 'identite',
                'path'  => $boutique->fichier_identite,
            ],
            [
                'icon'  => '📑',
                'label' => 'Attestation IFU',
                'type'  => 'ifu',
                'path'  => $boutique->fichier_ifu,
            ],
        ];

        return view('admin-vendeur-detail', compact('boutique', 'docs'));
    }

    public function fichier(Boutique $boutique, string $type): StreamedResponse
    {
        $column = match ($type) {
            'rccm'     => 'fichier_rccm',
            'identite' => 'fichier_identite',
            'ifu'      => 'fichier_ifu',
            default    => abort(404),
        };

        $path = $boutique->{$column};
        abort_if(! $path, 404);

        $normalized = ltrim(preg_replace('#^(storage/|public/|private/)#', '', $path), '/');

        $candidates = [
            ['disk' => 'local',  'path' => $path],
            ['disk' => 'local',  'path' => $normalized],
            ['disk' => 'public', 'path' => $path],
            ['disk' => 'public', 'path' => $normalized],
        ];

        foreach ($candidates as $candidate) {
            if (Storage::disk($candidate['disk'])->exists($candidate['path'])) {
                $fullPath = Storage::disk($candidate['disk'])->path($candidate['path']);
                $mime = mime_content_type($fullPath) ?: 'application/octet-stream';

                return Storage::disk($candidate['disk'])->response($candidate['path'], basename($candidate['path']), [
                    'Content-Type'        => $mime,
                    'Content-Disposition' => 'inline; filename="' . basename($candidate['path']) . '"',
                ]);
            }
        }

        // Repli vers le dossier storage de planetech-vendeur si les deux apps n'ont pas le même storage/
        $vendeurBase = base_path('../planetech-vendeur/storage/app');
        $fallbackPaths = [
            $vendeurBase . '/private/' . $normalized,
            $vendeurBase . '/public/' . $normalized,
            $vendeurBase . '/' . $normalized,
        ];

        foreach ($fallbackPaths as $fullPath) {
            if (is_file($fullPath)) {
                $mime = mime_content_type($fullPath) ?: 'application/octet-stream';

                return response()->stream(function () use ($fullPath) {
                    readfile($fullPath);
                }, 200, [
                    'Content-Type'        => $mime,
                    'Content-Disposition' => 'inline; filename="' . basename($fullPath) . '"',
                ]);
            }
        }

        abort(404, 'Fichier introuvable sur le stockage.');
    }

    public function valider(Request $request, Boutique $boutique)
    {
        $request->validate([
            'check_identite' => ['accepted'],
            'check_rccm'     => ['accepted'],
            'check_ifu'      => ['accepted'],
            'check_gps'      => ['accepted'],
        ], [
            '*.accepted' => 'Coche les 4 points de contrôle avant de valider le dossier.',
        ]);

        $boutique->loadMissing('user');

        $boutique->update([
            'statut'      => 'activation_a_payer',
            'motif_rejet' => null,
        ]);

        $mailMessage = $this->sendDecisionMail($boutique, 'valide');

        return back()->with(
            'status',
            "Dossier de « {$boutique->nom} » validé. {$mailMessage}"
        );
    }

    public function rejeter(Request $request, Boutique $boutique)
    {
        $data = $request->validate([
            'motif_rejet' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'motif_rejet.required' => 'Veuillez saisir un motif de refus.',
            'motif_rejet.min'      => 'Le motif de refus doit contenir au moins 5 caractères.',
        ]);

        $boutique->loadMissing('user');

        $boutique->update([
            'statut'      => 'rejete',
            'motif_rejet' => $data['motif_rejet'],
        ]);

        $mailMessage = $this->sendDecisionMail($boutique, 'rejete', $data['motif_rejet']);

        return back()->with(
            'status',
            "Dossier de « {$boutique->nom} » rejeté. {$mailMessage}"
        );
    }

    public function suspendre(Request $request, Boutique $boutique)
    {
        $data = $request->validate([
            'motif_rejet' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $boutique->loadMissing('user');

        $boutique->update([
            'statut'      => 'suspendu',
            'motif_rejet' => $data['motif_rejet'],
        ]);

        $mailMessage = $this->sendDecisionMail($boutique, 'rejete', $data['motif_rejet']);

        return back()->with(
            'status',
            "Boutique « {$boutique->nom} » suspendue. {$mailMessage}"
        );
    }

    private function sendDecisionMail(Boutique $boutique, string $decision, ?string $motif = null): string
    {
        $recipient = $boutique->user?->email;

        if (! $recipient) {
            return "Aucun e-mail vendeur trouvé, l'envoi n'a pas été effectué.";
        }

        try {
            Mail::to($recipient)->send(new BoutiqueDecisionMail($boutique, $decision, $motif));

            return "E-mail envoyé à {$recipient}.";
        } catch (\Throwable $e) {
            Log::error('Échec envoi mail décision boutique', [
                'boutique_id' => $boutique->id,
                'email'       => $recipient,
                'decision'    => $decision,
                'error'       => $e->getMessage(),
            ]);

            return "Statut mis à jour, mais l'envoi de l'e-mail à {$recipient} a échoué (voir les logs).";
        }
    }
}
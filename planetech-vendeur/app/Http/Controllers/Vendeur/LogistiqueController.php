<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Boutique;
use App\Models\Logistique;
use Illuminate\Http\Request;

class LogistiqueController extends Controller
{
    private const GRILLE = [
        'Cotonou Centre' => 1000,
        'Abomey-Calavi'  => 2500,
        'Porto-Novo'     => 3000,
        'Ouidah'         => 3500,
        'Bohicon'        => 5000,
        'Parakou'        => 9000,
        'Hors-zone'      => 12000,
    ];

    private const TAILLES_COLIS = [
        'petit' => 'Petit colis (≤ 2 kg)',
        'moyen' => 'Colis moyen (2–10 kg)',
        'grand' => 'Grand colis (> 10 kg)',
    ];

    public function show(Request $request)
    {
        $id = $request->user()->id;
        $boutique = Boutique::where('user_id', $id)->first();

        $positionBoutique = $boutique
            ? trim(implode(' · ', array_filter([
                $boutique->commune,
                $boutique->adresse,
                $boutique->repere,
            ])))
            : 'Position non renseignée';

        $logistique = Logistique::firstOrNew(['user_id' => $id], [
            'retrait'          => false,
            'livraison_locale' => false,
            'expedition_gare'  => false,
            'adresse_retrait'  => $boutique?->adresse,
            'zones'            => [],
        ]);

        return view('vendeur.logistique', [
            'logistique'       => $logistique,
            'boutique'         => $boutique,
            'positionBoutique' => $positionBoutique,
            'grille'           => self::GRILLE,
            'taillesColis'     => self::TAILLES_COLIS,
        ]);
    }

    public function update(Request $request)
    {
        $id = $request->user()->id;
        $boutique = Boutique::where('user_id', $id)->first();

        $data = $request->validate([
            'mode_action'         => 'nullable|string|in:ajout,liste',
            'destination'         => 'nullable|string|in:' . implode(',', array_keys(self::GRILLE)),
            'taille_colis'        => 'nullable|string|in:' . implode(',', array_keys(self::TAILLES_COLIS)),
            'prix_colis'          => 'nullable|integer|min:0|max:1000000',
            'zones'               => 'nullable|array',
            'zones.*.active'      => 'nullable|boolean',
            'zones.*.colis.petit' => 'nullable|integer|min:0|max:1000000',
            'zones.*.colis.moyen' => 'nullable|integer|min:0|max:1000000',
            'zones.*.colis.grand' => 'nullable|integer|min:0|max:1000000',
        ]);

        $logistique = Logistique::firstOrNew(['user_id' => $id]);
        $zones = is_array($logistique->zones) ? $logistique->zones : [];

        // 1) Ajout / mise à jour via le formulaire rapide (Destination + Taille + Prix)
        if (($data['mode_action'] ?? 'ajout') === 'ajout') {
            $dest   = $data['destination'] ?? null;
            $taille = $data['taille_colis'] ?? null;
            $prix   = $data['prix_colis'] ?? null;

            if ($dest && $taille && $prix !== null) {
                $colis = is_array($zones[$dest]['colis'] ?? null)
                    ? $zones[$dest]['colis']
                    : ['petit' => null, 'moyen' => null, 'grand' => null];

                $colis[$taille] = (int) $prix;

                $zones[$dest] = [
                    'active' => true,
                    'tarif'  => $colis['petit'] ?? $colis['moyen'] ?? $colis['grand'],
                    'colis'  => $colis,
                ];
            }
        }

        // 2) Modification directe depuis la liste
        if (($data['mode_action'] ?? null) === 'liste' && is_array($data['zones'] ?? null)) {
            foreach ($data['zones'] as $nom => $row) {
                if (! array_key_exists($nom, self::GRILLE) || ! is_array($row)) {
                    continue;
                }

                $colisRow = $row['colis'] ?? [];
                $petit = isset($colisRow['petit']) && is_numeric($colisRow['petit']) ? (int) $colisRow['petit'] : null;
                $moyen = isset($colisRow['moyen']) && is_numeric($colisRow['moyen']) ? (int) $colisRow['moyen'] : null;
                $grand = isset($colisRow['grand']) && is_numeric($colisRow['grand']) ? (int) $colisRow['grand'] : null;

                $aUnPrix = ($petit !== null || $moyen !== null || $grand !== null);
                $estCoche = $request->boolean("zones.$nom.active");

                // Actif si coché ou si au moins un prix est saisi dans la liste
                $active = $estCoche || $aUnPrix;

                // Si inactif, tous les prix restent à null (Prix non défini)
                if (! $active) {
                    $petit = null;
                    $moyen = null;
                    $grand = null;
                }

                $zones[$nom] = [
                    'active' => $active,
                    'tarif'  => $active ? ($petit ?? $moyen ?? $grand) : null,
                    'colis'  => [
                        'petit' => $petit,
                        'moyen' => $moyen,
                        'grand' => $grand,
                    ],
                ];
            }
        }

        // Synchroniser tarifs_colis (uniquement les tailles ayant au moins un prix défini sur une zone active)
        $tarifsColis = [];
        foreach (self::TAILLES_COLIS as $cle => $label) {
            $tarifsColis[$cle] = ['label' => $label, 'active' => false, 'prix' => null];
        }
        foreach ($zones as $z) {
            if (! empty($z['active'])) {
                foreach (['petit', 'moyen', 'grand'] as $taille) {
                    $val = $z['colis'][$taille] ?? null;
                    if (is_numeric($val)) {
                        $val = (int) $val;
                        $tarifsColis[$taille]['active'] = true;
                        $tarifsColis[$taille]['prix'] = $tarifsColis[$taille]['prix'] === null
                            ? $val
                            : min($tarifsColis[$taille]['prix'], $val);
                    }
                }
            }
        }

        $logistique->fill([
            'user_id'          => $id,
            'retrait'          => $request->boolean('retrait'),
            'livraison_locale' => $request->boolean('livraison_locale'),
            'expedition_gare'  => $request->boolean('expedition_gare'),
            'adresse_retrait'  => $boutique?->adresse,
            'zones'            => $zones,
            'tarifs_colis'     => $tarifsColis,
        ]);
        $logistique->save();

        return back()->with('succes', 'Enregistrement mis à jour.');
    }
}
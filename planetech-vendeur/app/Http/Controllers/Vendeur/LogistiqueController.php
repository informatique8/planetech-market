<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Boutique;
use App\Models\Logistique;
use Illuminate\Http\Request;

class LogistiqueController extends Controller
{
    // grille de référence Planetech (F CFA)
    private const GRILLE = [
        'Cotonou Centre' => 1000,
        'Abomey-Calavi'  => 2500,
        'Porto-Novo'     => 3000,
        'Ouidah'         => 3500,
        'Bohicon'        => 5000,
        'Parakou'        => 9000,
        'Hors-zone'      => 12000,
    ];

    public function show(Request $request)
    {
        $id = $request->user()->id;

        $logistique = Logistique::firstOrNew(['user_id' => $id], [
            'retrait' => false,
            'livraison_locale' => false,
            'expedition_gare' => false,
            'adresse_retrait' => Boutique::where('user_id', $id)->value('adresse'),
        ]);

        return view('vendeur.logistique', ['logistique' => $logistique, 'grille' => self::GRILLE]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'adresse_retrait' => 'required_if:retrait,1|nullable|string|max:255',
            'gratuit_des'     => 'nullable|integer|min:0|max:100000000',
            'zones'           => 'required|array',
            'zones.*.tarif'   => 'required|integer|min:0|max:1000000',
        ]);

        $zones = [];
        foreach (array_keys(self::GRILLE) as $i => $nom) {
            $zones[$nom] = [
                'active' => $request->boolean("zones.$i.active"),
                'tarif'  => (int) ($data['zones'][$i]['tarif'] ?? self::GRILLE[$nom]),
            ];
        }

        Logistique::updateOrCreate(['user_id' => $request->user()->id], [
            'retrait'          => $request->boolean('retrait'),
            'livraison_locale' => $request->boolean('livraison_locale'),
            'expedition_gare'  => $request->boolean('expedition_gare'),
            'adresse_retrait'  => $data['adresse_retrait'] ?? null,
            'gratuit_des'      => $data['gratuit_des'] ?? null,
            'zones'            => $zones,
        ]);

        return back()->with('succes', 'Vos réglages de livraison sont enregistrés.');
    }
}
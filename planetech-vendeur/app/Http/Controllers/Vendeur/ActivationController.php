<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Boutique;
use Illuminate\Http\Request;

class ActivationController extends Controller
{
    private function boutique(Request $request): Boutique
    {
        return Boutique::firstOrNew(['user_id' => $request->user()->id]);
    }

    public function show(Request $request)
    {
        return view('vendeur.activation', ['boutique' => $this->boutique($request)]);
    }

    public function store(Request $request)
    {
        $boutique = $this->boutique($request);
        abort_unless($boutique->modifiable(), 403);

        $regles = [
            'responsable' => 'required|string|max:100',
            'nom'         => 'required|string|max:100',
            'rccm'        => 'required|string|max:50',
            'ifu'         => 'required|digits:13',
            'commune'     => 'required|string|max:100',
            'repere'      => 'required|string|max:255',
            'adresse'     => 'required|string|max:255',
            'logo'        => [$boutique->logo ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];

        $fichiers = ['fichier_rccm', 'fichier_identite', 'fichier_ifu'];
        foreach ($fichiers as $f) {
            $regles[$f] = [$boutique->$f ? 'nullable' : 'required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'];
        }

        $data = $request->validate($regles);

        foreach ($fichiers as $f) {
            if ($request->hasFile($f)) {
                // disque privé : les pièces ne sont pas accessibles par URL
                $data[$f] = $request->file($f)->store("dossiers/{$boutique->user_id}", 'local');
            }
        }

        // le logo est public : les acheteurs pourront le voir
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $boutique->fill($data);
        $boutique->statut = 'en_attente';
        $boutique->motif_rejet = null;
        $boutique->save();

        return redirect()->route('vendeur.activation')->with('succes', 'Dossier envoyé. Il est en attente de contrôle.');
    }
}

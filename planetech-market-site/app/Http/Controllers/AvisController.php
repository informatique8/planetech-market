<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Boutique;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AvisController extends Controller
{
    public function store(Request $request, Boutique $boutique)
    {
        abort_unless($boutique->statut === 'actif', 404);
        // un vendeur ne note pas sa propre boutique
        abort_if($request->user() && $request->user()->id == $boutique->user_id, 403);

        $data = $request->validate([
            'note'        => 'required|integer|between:1,5',
            'nom'         => 'nullable|string|max:60',
            'commentaire' => 'nullable|string|max:500',
        ]);

        $jeton = $request->cookie('visiteur') ?: (string) Str::uuid();
        $auteur = $request->user() ? 'u' . $request->user()->id : 'v' . $jeton;

        // un seul avis par personne : un nouvel envoi remplace l'ancien
        Avis::updateOrCreate(['boutique_id' => $boutique->id, 'visiteur' => $auteur], $data);

        return back()->with('avis_ok', 'Merci pour votre avis !')
            ->withCookie(cookie('visiteur', $jeton, 60 * 24 * 365));
    }
}

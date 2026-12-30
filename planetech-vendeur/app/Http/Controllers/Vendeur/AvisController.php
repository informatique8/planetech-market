<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Avis;
use App\Models\Boutique;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function index(Request $request)
    {
        $boutique = Boutique::where('user_id', $request->user()->id)->first();
        $avis = Avis::where('boutique_id', $boutique?->id)->latest('updated_at')->get();

        return view('vendeur.avis', compact('boutique', 'avis'));
    }

    public function repondre(Request $request, Avis $avis)
    {
        $boutique = Boutique::where('user_id', $request->user()->id)->firstOrFail();
        abort_unless($avis->boutique_id == $boutique->id, 403);

        $data = $request->validate(['reponse' => 'required|string|max:500']);

        // la date de l'avis reste inchangée
        $avis->timestamps = false;
        $avis->forceFill($data)->save();

        return back()->with('succes', 'Réponse publiée.');
    }
}
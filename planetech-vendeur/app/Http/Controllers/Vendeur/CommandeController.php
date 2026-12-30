<?php

namespace App\Http\Controllers\Vendeur;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index(Request $request)
    {
        $statut = $request->query('statut');
        $q = $request->query('q');

        $commandes = Commande::with('lignes')
            ->where('vendeur_id', $request->user()->id)
            ->when($statut, fn ($r) => $r->where('statut', $statut))
            ->when($q, fn ($r) => $r->where(fn ($s) => $s->where('reference', 'like', "%$q%")
                ->orWhere('nom', 'like', "%$q%")->orWhere('prenom', 'like', "%$q%")))
            ->latest()->paginate(15)->withQueryString();

        return view('vendeur.commandes', compact('commandes', 'statut'));
    }

    public function show(Request $request, ?Commande $commande = null)
    {
        if (! $commande) {
            return redirect()->route('vendeur.commandes');
        }
        abort_unless($commande->vendeur_id == $request->user()->id, 403);

        return view('vendeur.commande-detail', ['commande' => $commande->load('lignes')]);
    }

    // étape suivante uniquement : impossible de sauter ou de revenir en arrière
    public function avancer(Request $request, Commande $commande)
    {
        abort_unless($commande->vendeur_id == $request->user()->id, 403);

        if (in_array($commande->statut, ['nouvelle', 'payee'])) {
            $commande->statut = 'preparation';
        } elseif ($commande->statut === 'preparation') {
            $data = $request->validate([
                'transporteur' => 'nullable|string|max:100',
                'contact_transporteur' => 'nullable|string|max:30',
                'recu' => 'nullable|image|max:2048',
            ]);
            $commande->transporteur = $data['transporteur'] ?? null;
            $commande->contact_transporteur = $data['contact_transporteur'] ?? null;
            if ($request->hasFile('recu')) {
                $commande->recu = $request->file('recu')->store('recus', 'public');
            }
            $commande->statut = 'expediee';
        } elseif ($commande->statut === 'expediee') {
            $commande->statut = 'livree';
        }
        $commande->save();

        return back()->with('succes', 'Commande mise à jour.');
    }
}
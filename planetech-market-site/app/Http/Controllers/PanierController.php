<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Product;
use App\Support\Panier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PanierController extends Controller
{
    public function voir()
    {
        return view('panier', ['groupes' => Panier::groupes(), 'zone' => session('zone', Panier::ZONES[0])]);
    }

    public function ajouter(Request $request, Product $produit)
    {
        $data = $request->validate(['qte' => 'nullable|integer|min:1|max:100000', 'var' => 'nullable|integer|min:0']);
        $variante = $data['var'] ?? null;
        $minimum = max(1, (int) $produit->moq);

        if (Panier::prix($produit, $minimum, $variante) === null) {
            $message = 'Ce produit est sur devis : contactez le vendeur.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->withErrors($message);
        }

        $panier = session('panier', []);
        $cle = $produit->id . '-' . $variante;
        $qte = ($panier[$cle]['qte'] ?? 0) + ($data['qte'] ?? $minimum);
        $panier[$cle] = ['produit_id' => $produit->id, 'variante' => $variante, 'qte' => max($minimum, $qte)];
        session(['panier' => $panier]);

        if ($request->expectsJson()) {
            return response()->json(['message' => $produit->nom . ' ajouté au panier', 'total' => Panier::nombre()]);
        }

        return redirect()->route('panier');
    }

    public function modifier(Request $request, string $cle)
    {
        $panier = session('panier', []);

        if (isset($panier[$cle])) {
            if ($request->input('action') === 'supprimer') {
                unset($panier[$cle]);
            } else {
                $minimum = max(1, (int) Product::find($panier[$cle]['produit_id'])?->moq);
                $qte = $request->input('action') === 'plus' ? $panier[$cle]['qte'] + 1
                    : ($request->input('action') === 'moins' ? $panier[$cle]['qte'] - 1 : (int) $request->input('qte'));
                $panier[$cle]['qte'] = min(100000, max($minimum, $qte));
            }
            session(['panier' => $panier]);
        }

        return back();
    }

    public function livraison(Request $request)
    {
        $data = $request->validate([
            'zone' => 'nullable|in:' . implode(',', Panier::ZONES),
            'vendeur' => 'nullable|integer',
            'mode' => 'nullable|in:' . implode(',', array_keys(Panier::MODES)),
        ]);

        if (! empty($data['zone'])) {
            session(['zone' => $data['zone']]);
        }
        if (! empty($data['mode'])) {
            session(['modes' => array_replace(session('modes', []), [$data['vendeur'] => $data['mode']])]);
        }

        return back();
    }

    public function commander(Request $request)
    {
        $client = $request->validate([
            'prenom' => 'required|string|max:60',
            'nom' => 'required|string|max:60',
            'telephone' => ['required', 'string', 'max:20', 'regex:/^\+?[\d\s.\-]{8,}$/'],
            'email' => 'required|email|max:255',
        ]);

        $groupes = Panier::groupes();

        if ($groupes->isEmpty() || $groupes->contains('desservie', false)) {
            return back()->withErrors('Vérifiez votre panier et le mode de livraison de chaque boutique.');
        }

        $zone = session('zone', Panier::ZONES[0]);
        $reference = 'PT-' . Str::upper(Str::random(8));

        DB::transaction(function () use ($groupes, $client, $zone, $reference, $request) {
            foreach ($groupes as $g) {
                $commande = Commande::create($client + [
                    'reference' => $reference,
                    'user_id' => $request->user()?->id,
                    'vendeur_id' => $g['vendeur'] ?: null,
                    'zone' => $zone,
                    'mode_livraison' => $g['mode'],
                    'frais_livraison' => $g['frais'],
                    'total_articles' => $g['sousTotal'],
                ]);

                foreach ($g['lignes'] as $l) {
                    $commande->lignes()->create([
                        'produit_id' => $l['produit']->id,
                        'nom' => $l['produit']->nom,
                        'variante' => $l['variante'],
                        'prix_unitaire' => $l['prix'],
                        'quantite' => $l['qte'],
                    ]);
                }
            }
        });

        session()->forget(['panier', 'modes']);

        return back()->with('commande_ok', "Commande $reference enregistrée. Merci !");
    }
}
<?php

namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Facades\DB;

class Panier
{
    public const ZONES = ['Cotonou Centre', 'Abomey-Calavi', 'Porto-Novo', 'Ouidah', 'Bohicon', 'Parakou', 'Hors-zone'];

    public const MODES = [
        'retrait'          => 'Retrait boutique',
        'livraison_locale' => 'Livraison locale',
        'expedition_gare'  => 'Expédition gare routière',
    ];

    private static function tableau($v): array
    {
        return is_array($v) ? $v : (json_decode((string) $v, true) ?: []);
    }

    // prix unitaire selon la quantité, calculé depuis la base
    public static function prix(Product $p, int $qte, $variante): ?float
    {
        $paliers = collect(self::tableau($p->prix_degressifs))->filter(fn ($x) => is_numeric($x['prix'] ?? null));
        if ($paliers->isEmpty()) {
            return null;
        }
        $min = fn ($x) => (int) ($x['min'] ?? $x['qte_min'] ?? $x['quantite_min'] ?? $x['quantite'] ?? 0);
        $palier = $paliers->filter(fn ($x) => $min($x) <= $qte)->sortByDesc($min)->first();
        $prix = (float) ($palier['prix'] ?? $paliers->max('prix'));

        return $prix + (float) (self::tableau($p->variantes)[$variante]['supplement'] ?? 0);
    }

    public static function nomVariante(Product $p, $variante): ?string
    {
        $v = $variante === null ? null : (self::tableau($p->variantes)[$variante] ?? null);

        return $v ? ($v['nom'] ?? $v['name'] ?? $v['valeur'] ?? null) : null;
    }

    public static function nombre(): int
    {
        return (int) collect(session('panier', []))->sum('qte');
    }

    // articles regroupés par boutique, avec les frais de livraison
    public static function groupes()
    {
        $panier = collect(session('panier', []));
        $produits = Product::with('boutique')->findMany($panier->pluck('produit_id'))->keyBy('id');
        $zone = session('zone', self::ZONES[0]);
        $choix = session('modes', []);

        return $panier->map(function ($ligne, $cle) use ($produits) {
            $p = $produits[$ligne['produit_id']] ?? null;
            $prix = $p ? self::prix($p, $ligne['qte'], $ligne['variante']) : null;

            return $prix === null ? null : [
                'cle' => $cle, 'produit' => $p, 'qte' => $ligne['qte'], 'prix' => $prix,
                'variante' => self::nomVariante($p, $ligne['variante']),
                'total' => $prix * $ligne['qte'],
            ];
        })->filter()->groupBy(fn ($l) => (int) $l['produit']->user_id)->map(function ($lignes, $vendeur) use ($zone, $choix) {
            $reglages = DB::table('logistiques')->where('user_id', $vendeur)->first();
            $modes = $reglages ? array_filter(self::MODES, fn ($m) => $reglages->$m, ARRAY_FILTER_USE_KEY) : [];
            $mode = isset($modes[$choix[$vendeur] ?? '']) ? $choix[$vendeur] : array_key_first($modes);
            $sousTotal = $lignes->sum('total');
            $frais = 0;
            $desservie = true;

            if ($mode && $mode !== 'retrait') {
                $z = json_decode($reglages->zones ?? '[]', true)[$zone] ?? null;
                $desservie = (bool) ($z['active'] ?? false);
                $gratuit = $reglages->gratuit_des && $sousTotal >= $reglages->gratuit_des;
                $frais = $desservie && ! $gratuit ? (int) $z['tarif'] : 0;
            }

            return [
                'vendeur' => $vendeur,
                'boutique' => $lignes->first()['produit']->boutique,
                'lignes' => $lignes, 'modes' => $modes, 'mode' => $mode,
                'sousTotal' => $sousTotal, 'frais' => $frais, 'desservie' => $desservie,
            ];
        });
    }
}
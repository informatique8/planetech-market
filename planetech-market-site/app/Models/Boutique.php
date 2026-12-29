<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Boutique extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produits()
    {
        return $this->hasMany(Product::class, 'user_id', 'user_id')
            ->where('statut', '!=', 'brouillon');
    }

    // adresse d'un fichier enregistré par l'espace vendeur
    public static function fichier(?string $chemin): ?string
    {
        if (! $chemin || Str::startsWith($chemin, ['http://', 'https://'])) {
            return $chemin;
        }

        return config('app.vendeur_url') . '/storage/' . preg_replace('#^/?(storage/)?#', '', $chemin);
    }

    public static function image(Product $produit): ?string
    {
        $img = collect($produit->images ?? [])->first();

        return static::fichier(is_array($img) ? ($img['path'] ?? $img['url'] ?? null) : $img);
    }

    public function anciennete(): string
    {
        $annees = (int) $this->user?->created_at?->diffInYears(now());

        return $annees > 0 ? $annees . ($annees > 1 ? ' ans' : ' an') . ' sur Planetech' : 'Nouveau sur Planetech';
    }

    public function categories(): string
    {
        return $this->produits->pluck('categorie')->filter()->unique()->take(3)->implode(', ');
    }

    public function avis()
    {
        return $this->hasMany(Avis::class);

        }

}

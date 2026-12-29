<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'nom',
        'marque',
        'sku',
        'categorie',
        'sous_categorie',
        'attribut',
        'description',
        'attributs',
        'variantes',
        'prix_degressifs',
        'moq',
        'echantillon_autorise',
        'prix_echantillon',
        'images',
        'video',
        'statut',
    ];

    protected $casts = [
        'attributs'            => 'array',
        'variantes'            => 'array',
        'prix_degressifs'      => 'array',
        'images'               => 'array',
        'echantillon_autorise' => 'boolean',
    ];

    // Prix le plus bas parmi les paliers (colonne « Prix dès »)
    protected function prixDes(): Attribute
    {
        return Attribute::get(fn () => collect($this->prix_degressifs)->min('prix'));
    }

    // Somme du stock de toutes les variantes (null si aucune variante)
    protected function stockTotal(): Attribute
    {
        return Attribute::get(fn () => empty($this->variantes)
            ? null
            : collect($this->variantes)->sum('stock'));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function boutique(): HasOneThrough
    {
        return $this->hasOneThrough(
            Boutique::class,
            User::class,
            'id',       // users.id
            'user_id',  // boutiques.user_id
            'user_id',  // products.user_id
            'id'        // users.id
        );
    }

    /**
     * Produits visibles sur le site public :
     * - produit actif/publié (adapte la valeur si tu utilises 'actif' ou 'publie')
     * - boutique du vendeur ayant payé l'activation (statut 'actif')
     */
    public function scopeVisibleSurSite(Builder $query): Builder
    {
        return $query
            ->where('statut', 'actif')
            ->whereHas('user.boutique', function (Builder $q) {
                $q->where('statut', 'actif');
            });
    }

    protected static function booted(): void
    {
        static::creating(function ($produit) {
            $produit->user_id ??= auth()->id();
        });
    }
}
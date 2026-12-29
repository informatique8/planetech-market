<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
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
        'attributs' => 'array',
        'variantes' => 'array',
        'prix_degressifs' => 'array',
        'images' => 'array',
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

    protected static function booted(): void
{
    static::creating(function ($produit) {
        $produit->user_id ??= auth()->id();
    });
}
}

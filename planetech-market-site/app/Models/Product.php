<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'attributs' => 'array',
        'variantes' => 'array',
        'prix_degressifs' => 'array',
        'images' => 'array',
        'echantillon_autorise' => 'boolean',
    ];

    public function boutique()
    {
        return $this->hasOne(Boutique::class, 'user_id', 'user_id')
            ->where('statut', 'actif');
    }

    public function boutiqueAny()
    {
        return $this->hasOne(Boutique::class, 'user_id', 'user_id');
    }
}
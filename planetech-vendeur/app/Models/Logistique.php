<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logistique extends Model
{
    protected $fillable = [
        'user_id',
        'retrait',
        'livraison_locale',
        'expedition_gare',
        'adresse_retrait',
        'gratuit_des',
        'zones',
        'tarifs_colis',
    ];

    protected $casts = [
        'retrait'          => 'boolean',
        'livraison_locale' => 'boolean',
        'expedition_gare'  => 'boolean',
        'zones'            => 'array',
        'tarifs_colis'     => 'array',
    ];
}
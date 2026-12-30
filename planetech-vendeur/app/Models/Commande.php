<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    public const STATUTS = [
        'nouvelle'    => ['En attente', 'p-m'],
        'payee'       => ['Payée', 'p-i'],
        'preparation' => ['En préparation', 'p-w'],
        'expediee'    => ['Expédiée', 'p-i'],
        'livree'      => ['Livrée', 'p-ok'],
    ];

    public const MODES = [
        'retrait'          => 'Retrait boutique',
        'livraison_locale' => 'Livraison locale',
        'expedition_gare'  => 'Expédition gare routière',
    ];

    public function lignes()
    {
        return $this->hasMany(CommandeLigne::class);
    }

    public function numero(): string
    {
        return $this->reference . '-' . $this->id;
    }

    public function commission(): int
    {
        return (int) round($this->total_articles * 0.05);
    }

    public function net(): int
    {
        return $this->total_articles - $this->commission();
    }

    public function libelleMode(): string
    {
        return self::MODES[$this->mode_livraison] ?? 'À convenir';
    }
}
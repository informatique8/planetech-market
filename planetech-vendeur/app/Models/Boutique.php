<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boutique extends Model
{
    // statut est absent volontairement : le vendeur ne doit pas pouvoir le modifier
    protected $fillable = [
        'user_id', 'responsable', 'nom', 'rccm', 'ifu', 'fichier_rccm',
        'fichier_identite', 'fichier_ifu', 'commune', 'repere', 'adresse', 'logo',
    ];

    // état d'un vendeur qui n'a pas encore envoyé de dossier
    protected $attributes = ['statut' => 'brouillon'];

    public function modifiable(): bool
    {
        return in_array($this->statut, ['brouillon', 'rejete'], true);
    }

    public function etape(): int
    {
        $etapes = [
            'brouillon'          => 2,
            'rejete'             => 2,
            'suspendu'           => 2,
            'en_attente'         => 3,
            'valide'             => 4,
            'activation_a_payer' => 4,
            'actif'              => 5,
        ];

        return $etapes[$this->statut] ?? 1;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Boutique extends Model
{
    protected $fillable = [
        'user_id',
        'responsable',
        'nom',
        'rccm',
        'ifu',
        'fichier_rccm',
        'fichier_identite',
        'fichier_ifu',
        'commune',
        'repere',
        'adresse',
        'logo',
        'statut',
        'motif_rejet',
        'paye_le',
    ];

    protected $casts = [
        'paye_le' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            'en_attente'        => 'Dossier à valider',
            'activation_a_payer'=> 'Validé · activation à payer',
            'actif'             => 'Actif · Vérifié',
            'suspendu'          => 'Suspendu',
            default             => ucfirst((string) $this->statut),
        };
    }

    public function getStatutBadgeClassAttribute(): string
    {
        return match ($this->statut) {
            'en_attente'        => 'pill p-w',
            'activation_a_payer'=> 'pill p-i',
            'actif'             => 'pill p-ok',
            'suspendu'          => 'pill p-b',
            default             => 'pill p-b',
        };
    }
}
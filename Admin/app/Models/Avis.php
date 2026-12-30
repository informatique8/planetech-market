<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Avis extends Model
{
    protected $table = 'avis';

    protected $fillable = [
        'boutique_id',
        'visiteur',
        'nom',
        'note',
        'commentaire',
        'est_masque',
        'motif_masquage',
        'masque_le',
    ];

    protected $casts = [
        'note'       => 'integer',
        'est_masque' => 'boolean',
        'masque_le'  => 'datetime',
    ];

    public function boutique(): BelongsTo
    {
        return $this->belongsTo(Boutique::class);
    }
}
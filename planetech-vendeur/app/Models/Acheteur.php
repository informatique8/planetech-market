<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acheteur extends Model
{
    protected $hidden = ['password', 'remember_token'];

    // permet à la vue d'utiliser $conv->client->name
    public function getNameAttribute(): string
    {
        return trim($this->prenom . ' ' . $this->nom);
    }
}
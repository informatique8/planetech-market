<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commande extends Model
{
    protected $guarded = [];

    public function lignes()
    {
        return $this->hasMany(CommandeLigne::class);
    }
}
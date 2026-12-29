<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Boutique extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function produits()
    {
        return $this->hasMany(Product::class, 'user_id', 'user_id')
            ->where('statut', '!=', 'brouillon');
    }
}

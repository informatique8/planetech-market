<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Acheteur extends Authenticatable
{
    protected $fillable = ['prenom', 'nom', 'email', 'telephone', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];
}
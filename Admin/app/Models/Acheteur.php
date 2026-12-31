<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Facades\Schema;

class Acheteur extends Authenticatable
{
    protected $fillable = ['prenom', 'nom', 'email', 'telephone', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['password' => 'hashed'];

    public function getNomCompletAttribute(): string
    {
        return trim(($this->prenom ?? '') . ' ' . ($this->nom ?? '')) ?: ($this->email ?? 'Acheteur');
    }

    public function commandes()
    {
        $fk = $this->resolveForeignKey('commandes', ['acheteur_id', 'user_id', 'client_id', 'buyer_id']);

        return $this->hasMany(Commande::class, $fk);
    }

    public function litiges()
    {
        $fk = $this->resolveForeignKey('litiges', ['acheteur_id', 'user_id', 'client_id', 'buyer_id']);

        return $this->hasMany(Litige::class, $fk);
    }

    private function resolveForeignKey(string $table, array $candidates): string
    {
        if (Schema::hasTable($table)) {
            foreach ($candidates as $column) {
                if (Schema::hasColumn($table, $column)) {
                    return $column;
                }
            }
        }

        return $candidates[0];
    }
}
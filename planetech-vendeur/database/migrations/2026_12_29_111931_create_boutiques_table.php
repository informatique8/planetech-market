<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('boutiques', function (Blueprint $table) {
        $table->id();
        // le lien avec la table users : un dossier par vendeur
        $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
        $table->string('responsable');
        $table->string('nom');
        $table->string('rccm');
        $table->string('ifu');
        $table->string('fichier_rccm');
        $table->string('fichier_identite');
        $table->string('fichier_ifu');
        $table->string('commune');
        $table->string('repere');
        $table->string('adresse');
        $table->string('logo');
        $table->string('statut')->default('en_attente');
        $table->text('motif_rejet')->nullable();
        $table->timestamp('paye_le')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boutiques');
    }
};

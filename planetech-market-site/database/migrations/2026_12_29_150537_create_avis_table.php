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
    Schema::create('avis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('boutique_id')->constrained()->cascadeOnDelete();
        $table->string('visiteur');          // identifie l'auteur, connecté ou non
        $table->string('nom')->nullable();
        $table->unsignedTinyInteger('note'); // de 1 à 5
        $table->text('commentaire')->nullable();
        $table->timestamps();
        $table->unique(['boutique_id', 'visiteur']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avis');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->index();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendeur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('prenom');
            $table->string('nom');
            $table->string('telephone');
            $table->string('email');
            $table->string('zone');
            $table->string('mode_livraison')->nullable();
            $table->unsignedInteger('frais_livraison')->default(0);
            $table->unsignedBigInteger('total_articles');
            $table->string('statut')->default('nouvelle');
            $table->timestamps();
        });

        Schema::create('commande_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commande_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('produit_id')->nullable();
            $table->string('nom');
            $table->string('variante')->nullable();
            $table->unsignedInteger('prix_unitaire');
            $table->unsignedInteger('quantite');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commande_lignes');
        Schema::dropIfExists('commandes');
    }
};
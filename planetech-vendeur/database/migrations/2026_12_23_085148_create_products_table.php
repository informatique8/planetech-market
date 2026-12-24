<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('marque')->nullable();
            $table->string('sku')->unique();
            $table->string('categorie');
            $table->text('description')->nullable();
            $table->json('attributs')->nullable();
            $table->json('variantes')->nullable();
            $table->json('prix_degressifs')->nullable();
            $table->unsignedInteger('moq')->default(1);
            $table->boolean('echantillon_autorise')->default(false);
            $table->unsignedInteger('prix_echantillon')->nullable();
            $table->json('images')->nullable();
            $table->string('video')->nullable();
            $table->string('statut')->default('brouillon');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

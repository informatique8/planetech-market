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
    Schema::create('logistiques', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
        $table->boolean('retrait')->default(false);
        $table->boolean('livraison_locale')->default(false);
        $table->boolean('expedition_gare')->default(false);
        $table->string('adresse_retrait')->nullable();
        $table->unsignedInteger('gratuit_des')->nullable();
        $table->json('zones')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistiques');
    }
};

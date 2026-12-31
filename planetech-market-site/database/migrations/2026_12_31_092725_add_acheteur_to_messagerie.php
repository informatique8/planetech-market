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
    Schema::table('conversations', function (Blueprint $table) {
        $table->unsignedBigInteger('client_id')->nullable()->change();
        $table->foreignId('acheteur_id')->nullable()->constrained('acheteurs')->cascadeOnDelete();
        $table->unique(['acheteur_id', 'boutique_id']);
    });

    Schema::table('messages', function (Blueprint $table) {
        $table->unsignedBigInteger('sender_id')->nullable()->change();
        $table->foreignId('acheteur_id')->nullable()->constrained('acheteurs')->cascadeOnDelete();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messagerie', function (Blueprint $table) {
            //
        });
    }
};

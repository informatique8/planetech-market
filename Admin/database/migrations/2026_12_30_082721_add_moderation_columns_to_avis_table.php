<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('avis', function (Blueprint $table) {
            $table->boolean('est_masque')->default(false)->after('commentaire');
            $table->text('motif_masquage')->nullable()->after('est_masque');
            $table->timestamp('masque_le')->nullable()->after('motif_masquage');
        });
    }

    public function down(): void
    {
        Schema::table('avis', function (Blueprint $table) {
            $table->dropColumn(['est_masque', 'motif_masquage', 'masque_le']);
        });
    }
};
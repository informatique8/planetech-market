<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logistiques', function (Blueprint $table) {
            if (! Schema::hasColumn('logistiques', 'tarifs_colis')) {
                $table->json('tarifs_colis')->nullable()->after('zones');
            }
        });
    }

    public function down(): void
    {
        Schema::table('logistiques', function (Blueprint $table) {
            if (Schema::hasColumn('logistiques', 'tarifs_colis')) {
                $table->dropColumn('tarifs_colis');
            }
        });
    }
};
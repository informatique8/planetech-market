<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('avis', function (Blueprint $table) {
            $table->text('reponse')->nullable();
        });
        Schema::table('boutiques', function (Blueprint $table) {
            $table->text('presentation')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('avis', fn (Blueprint $table) => $table->dropColumn('reponse'));
        Schema::table('boutiques', fn (Blueprint $table) => $table->dropColumn('presentation'));
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->change();

            $table->string('social_provider')->nullable();
            $table->string('social_id')->nullable();

            $table->unique(
                ['social_provider', 'social_id'],
                'users_social_provider_id_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_social_provider_id_unique');
            $table->dropColumn(['social_provider', 'social_id']);
            $table->string('phone', 20)->nullable(false)->change();
        });
    }
};
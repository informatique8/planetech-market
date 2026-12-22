<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'parent_id')) {
                $table->foreignId('parent_id')
                    ->nullable()
                    ->after('slug')
                    ->constrained('categories')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('categories', 'level')) {
                $table->unsignedTinyInteger('level')
                    ->default(0)
                    ->after('parent_id');
            }

            if (!Schema::hasColumn('categories', 'attributes')) {
                $table->json('attributes')
                    ->nullable()
                    ->after('level');
            }

            if (!Schema::hasColumn('categories', 'sort_order')) {
                $table->unsignedInteger('sort_order')
                    ->default(0)
                    ->after('attributes');
            }

            if (!Schema::hasColumn('categories', 'is_active')) {
                $table->boolean('is_active')
                    ->default(true)
                    ->after('sort_order');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'parent_id')) {
                $table->dropForeign(['parent_id']);
                $table->dropColumn('parent_id');
            }
            foreach (['level', 'attributes', 'sort_order', 'is_active'] as $col) {
                if (Schema::hasColumn('categories', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
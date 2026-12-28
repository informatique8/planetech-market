<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class GeneralCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Énergie solaire & sécurité' => [
                'Caméras solaires',
                'Panneaux',
                'Batteries',
                'Lampadaires',
                'Alarmes',
                'Onduleurs',
            ],

            'Électroménager' => [
                'Réfrigérateurs',
                'Ventilateurs',
                'Cuisinières',
                'Téléviseurs',
                'Machines à laver',
                'Climatiseurs',
            ],

            'Matériaux de construction' => [
                'Ciment',
                'Fer à béton',
                'Portes',
                'Tôles',
                'Peinture',
                'Bois',
            ],

            'Textiles & pagnes' => [
                'Pagnes Wax',
                'Tissus',
                'Casquettes',
                'Uniformes',
                'Couture',
                'Friperie',
            ],

            'Téléphonie & informatique' => [
                'Smartphones',
                'Ordinateurs',
                'Écouteurs',
                'Chargeurs',
                'Imprimantes',
                'Routeurs',
            ],

            'Agroalimentaire' => [
                'Gari',
                'Maïs',
                'Arachides',
                'Piment',
                'Huile de palme',
                'Poisson fumé',
            ],
        ];

        DB::transaction(function () use ($categories) {

            // Remplacer les anciennes catégories
            Category::query()->delete();

            foreach ($categories as $categoryName => $subcategories) {

                $parent = Category::create([
                    'name' => $categoryName,
                    'slug' => Str::slug($categoryName),
                    'parent_id' => null,
                    'level' => 0,
                    'image' => null,
                    'sort_order' => 0,
                    'is_active' => true,
                ]);

                foreach ($subcategories as $index => $subcategoryName) {
                    Category::create([
                        'name' => $subcategoryName,
                        'slug' => Str::slug($categoryName . '-' . $subcategoryName),
                        'parent_id' => $parent->id,
                        'level' => 1,
                        'image' => null,
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ]);
                }
            }
        });
    }
}


<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GeneralCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Catégories pour vous',
            'Vêtements et accessoires',
            'Électronique grand public',
            'Sports et divertissement',
            'Bijoux, lunettes et montres',
            'Emballage et impression',
            'Maison et Jardin',
            'Vêtements de sport et de plein air',
            'Beauté',
            'Chaussures et accessoires',
            'Bagages, sacs et valises',
            'Parents, enfants et jouets',
            'Soins personnels et soins à domicile',
            'Santé et médecine',
            'Cadeaux et artisanat',
            'Fournitures pour animaux de compagnie',
            'Fournitures scolaires et de bureau',
        ];

        foreach ($categories as $index => $name) {
            Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name'       => $name,
                    'parent_id'  => null,
                    'level'      => 0,
                    'attributes' => [],
                    'sort_order' => $index,
                    'is_active'  => true,
                ]
            );
        }
    }
}
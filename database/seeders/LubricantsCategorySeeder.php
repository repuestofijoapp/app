<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LubricantsCategorySeeder extends Seeder
{
    public function run(): void
    {
        $parentName = 'Lubricantes y Fluidos';
        $parent = Category::firstOrCreate(
            ['slug' => Str::slug($parentName)],
            [
                'name' => $parentName,
                'icon' => 'fas fa-oil-can',
                'parent_id' => null,
                'order' => 9,
            ]
        );

        $subcategories = [
            'Aceite de motor',
            'Aceite de transmisión automática (ATF/CVT/DCT)',
            'Aceite de caja manual y diferencial',
            'Refrigerante/anticongelante',
            'Líquido de frenos',
        ];

        foreach ($subcategories as $index => $subName) {
            Category::firstOrCreate(
                ['slug' => Str::slug($subName)],
                [
                    'name' => $subName,
                    'parent_id' => $parent->id,
                    'order' => $index + 1,
                ]
            );
        }
    }
}

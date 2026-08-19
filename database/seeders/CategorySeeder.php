<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        collect([
            'Aliments bovins', 'Aliments ovins', 'Aliments caprins', 'Aliments volailles',
            'Son', 'Maïs', 'Tourteaux', 'Compléments alimentaires', 'Minéraux',
            'Produits vétérinaires', 'Autres',
        ])->each(fn (string $name) => Category::query()->firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        ));
    }
}

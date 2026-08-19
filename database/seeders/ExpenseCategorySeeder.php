<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategorySeeder extends Seeder
{
    public function run(): void
    {
        collect([
            'Transport', 'Livraison', 'Carburant', 'Loyer', 'Électricité',
            'Eau', 'Téléphone', 'Salaires', 'Manutention', 'Réparation',
            'Entretien', 'Autres',
        ])->each(fn (string $name) => ExpenseCategory::query()->firstOrCreate(['name' => $name]));
    }
}

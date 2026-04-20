<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\Family;
use Illuminate\Database\Seeder;

class BudgetSeeder extends Seeder
{
    public function run(): void
    {
        $family = Family::first();
        $year = 2026;
        $month = 4; // Avril 2026 (mois en cours)

        // Récupérer les catégories déjà créées
        $categories = Category::where('family_id', $family->id)->get();

        foreach ($categories as $category) {
            $amount = match ($category->name) {
                'Alimentation' => 150000,
                'Transport'    => 80000,
                'Loisirs'      => 50000,
                'Factures'     => 120000,
                'Santé'        => 30000,
                'Éducation'    => 40000,
                'Salaire'      => 0,      // Pas de budget pour les revenus
                'Business'     => 0,
                'Allocation'   => 0,
                default        => 30000,
            };

            if ($amount > 0) {
                Budget::create([
                    'family_id'   => $family->id,
                    'category_id' => $category->id,
                    'year'        => $year,
                    'month'       => $month,
                    'amount'      => $amount,
                ]);
            }
        }
    }
}

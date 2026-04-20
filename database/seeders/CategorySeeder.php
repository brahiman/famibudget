<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Family;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $family = Family::first();

        // Dépenses
        $expenses = [
            ['name' => 'Alimentation', 'type' => 'expense', 'color' => '#f59e0b', 'icon' => 'bi-cart'],
            ['name' => 'Transport', 'type' => 'expense', 'color' => '#10b981', 'icon' => 'bi-car-front'],
            ['name' => 'Loisirs', 'type' => 'expense', 'color' => '#8b5cf6', 'icon' => 'bi-film'],
            ['name' => 'Factures', 'type' => 'expense', 'color' => '#ef4444', 'icon' => 'bi-receipt'],
            ['name' => 'Santé', 'type' => 'expense', 'color' => '#ec4899', 'icon' => 'bi-heart-pulse'],
            ['name' => 'Éducation', 'type' => 'expense', 'color' => '#06b67f', 'icon' => 'bi-book'],
        ];

        // Revenus
        $incomes = [
            ['name' => 'Salaire', 'type' => 'income', 'color' => '#10b981', 'icon' => 'bi-briefcase'],
            ['name' => 'Business', 'type' => 'income', 'color' => '#3b82f6', 'icon' => 'bi-graph-up'],
            ['name' => 'Allocation', 'type' => 'income', 'color' => '#8b5cf6', 'icon' => 'bi-gift'],
        ];

        foreach (array_merge($expenses, $incomes) as $cat) {
            Category::create(array_merge($cat, ['family_id' => $family->id]));
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Family;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        $family = Family::first();

        Account::insert([
            ['family_id' => $family->id, 'name' => 'Banque (Coris)', 'type' => 'bank', 'initial_balance' => 850000, 'currency' => 'XOF', 'icon' => 'bi-bank'],
            ['family_id' => $family->id, 'name' => 'Cash', 'type' => 'cash', 'initial_balance' => 45000, 'currency' => 'XOF', 'icon' => 'bi-cash-stack'],
            ['family_id' => $family->id, 'name' => 'Orange Money', 'type' => 'mobile_money', 'initial_balance' => 125000, 'currency' => 'XOF', 'icon' => 'bi-phone'],
        ]);
    }
}

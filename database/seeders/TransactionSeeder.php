<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\Category;
use App\Models\Family;
use App\Models\Member;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $family = Family::first();
        $members = Member::where('family_id', $family->id)->get();
        $accounts = Account::where('family_id', $family->id)->get();

        // Quelques transactions récentes (Avril 2026)
        $transactions = [
            // Dépenses
            [
                'member_name' => 'Brahiman BOURGOU',
                'category'    => 'Alimentation',
                'account'     => 'Cash',
                'amount'      => 28500,
                'date'        => '2026-04-07',
                'description' => 'Courses Supermarché Leclerc',
            ],
            [
                'member_name' => 'Aïcha BOURGOU',
                'category'    => 'Transport',
                'account'     => 'Orange Money',
                'amount'      => 12000,
                'date'        => '2026-04-06',
                'description' => 'Essence moto',
            ],
            [
                'member_name' => 'Fatou BOURGOU',
                'category'    => 'Loisirs',
                'account'     => 'Cash',
                'amount'      => 8500,
                'date'        => '2026-04-05',
                'description' => 'Cinéma avec amies',
            ],
            [
                'member_name' => 'Brahiman BOURGOU',
                'category'    => 'Factures',
                'account'     => 'Banque (Coris)',
                'amount'      => 45000,
                'date'        => '2026-04-03',
                'description' => 'Facture NEON',
            ],

            // Revenus
            [
                'member_name' => 'Aïcha BOURGOU',
                'category'    => 'Salaire',
                'account'     => 'Banque (Coris)',
                'amount'      => 850000,
                'date'        => '2026-04-01',
                'description' => 'Salaire du mois',
            ],
        ];

        foreach ($transactions as $t) {
            $member = $members->firstWhere('name', $t['member_name']);
            $category = Category::where('family_id', $family->id)
                ->where('name', $t['category'])
                ->first();
            $account = $accounts->firstWhere('name', $t['account']);

            Transaction::create([
                'family_id'        => $family->id,
                'member_id'        => $member?->id,
                'account_id'       => $account->id,
                'category_id'      => $category->id,
                'type'             => $category->type,
                'amount'           => $t['amount'],
                'transaction_date' => $t['date'],
                'description'      => $t['description'],
            ]);
        }
    }
}

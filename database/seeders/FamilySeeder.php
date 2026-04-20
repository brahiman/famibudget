<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\User;
use Illuminate\Database\Seeder;

class FamilySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first(); // Brahiman (premier utilisateur)

        Family::create([
            'name'       => 'Famille BOURGOU',
            'currency'   => 'XOF',
            'owner_id'   => $user->id,
            'description'=> 'Famille de Brahiman à Ouaga',
        ]);
    }
}

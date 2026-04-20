<?php

namespace Database\Seeders;

use App\Models\Family;
use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $family = Family::first();

        Member::insert([
            ['family_id' => $family->id, 'user_id' => 1, 'name' => 'Brahiman BOURGOU', 'role' => 'adulte', 'is_active' => true],
            ['family_id' => $family->id, 'user_id' => null, 'name' => 'Aïcha BOURGOU', 'role' => 'adulte', 'is_active' => true],
            ['family_id' => $family->id, 'user_id' => null, 'name' => 'Fatou BOURGOU', 'role' => 'enfant', 'is_active' => true],
            ['family_id' => $family->id, 'user_id' => null, 'name' => 'Moussa BOURGOU', 'role' => 'enfant', 'is_active' => true],
        ]);
    }
}

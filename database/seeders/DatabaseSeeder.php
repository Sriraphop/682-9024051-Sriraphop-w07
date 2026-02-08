<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Community;
use App\Models\ExpertPerson;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $c1 = Community::create(['name' => 'Community A']);
        $c2 = Community::create(['name' => 'Community B']);

        ExpertPerson::create([
            'fname' => 'John',
            'lname' => 'Doe',
            'description' => 'Expert in Agriculture',
            'community_id' => $c1->id
        ]);
        
        ExpertPerson::create([
            'fname' => 'Jane',
            'lname' => 'Smith',
            'description' => 'Expert in Handicrafts',
            'community_id' => $c2->id
        ]);
    }
}

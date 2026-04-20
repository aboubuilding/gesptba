<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UserProjet;

class UserProjetSeeder extends Seeder
{
    public function run(): void
    {
        UserProjet::factory()->count(5)->create();
    }
}

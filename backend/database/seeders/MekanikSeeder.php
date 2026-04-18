<?php

namespace Database\Seeders;

use App\Models\Mekanik;
use Illuminate\Database\Seeder;

class MekanikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mekanik::factory()
            ->count(10)
            ->create();
    }
}

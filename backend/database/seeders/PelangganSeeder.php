<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()
            ->count(10)
            ->pelanggan()
            ->has(Pelanggan::factory()
                ->has(Kendaraan::factory()->count(3)))
            ->create(['password' => 'pelanggan123']);
    }
}

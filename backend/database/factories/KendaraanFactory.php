<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kendaraan>
 */
class KendaraanFactory extends Factory
{
    public array $kodeWilayahNomorPlat = ['A', 'B', 'D', 'F', 'E', 'T', 'Z', 'H', 'K', 'R', 'G', 'AA', 'AB', 'AD', 'L', 'M', 'N', 'P', 'S', 'W', 'AE', 'AG', 'DK', 'DR', 'DH', 'EA', 'EB', 'KB', 'KT', 'DA', 'KH', 'KU', 'DD', 'DN', 'DT', 'DL', 'DM', 'DC', 'DE', 'DG', 'PA', 'PB', 'DS'];

    public array $mereks = ['Toyota', 'Isuzu', 'Mitsubishi', 'Ford', 'Nissan', 'Chevrolet', 'Hyundai', 'Mazda', 'Kia', 'Land Rover'];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor_plat' => strtoupper(
                fake()->randomElement($this->kodeWilayahNomorPlat).' '.
                fake()->unique(true)->numberBetween(1000, 9999).' '.
                strtoupper(fake()->unique(true)->lexify('???'))
            ),
            'nomor_rangka' => uniqid('rangka-'),
            'nomor_mesin' => uniqid('mesin-'),
            'merek' => $merek = fake()->randomElement($this->mereks),
            'model' => uniqid("$merek-"),
            'tahun' => fake()->year(),
            'foto_url' => fake()->imageUrl(),
        ];
    }
}

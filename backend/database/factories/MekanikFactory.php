<?php

namespace Database\Factories;

use App\Enums\MekanikStatusKerja;
use App\Models\Jasa;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Mekanik>
 */
class MekanikFactory extends Factory
{
    protected static array $jasaNamas;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        if (! isset(self::$jasaNamas)) {
            self::$jasaNamas = Jasa::pluck('nama')->toArray();
        }

        return [
            'kode' => 'MEK-'.Str::upper(Str::random(4)),
            'nama' => fake()->name(),
            'telepon' => fake()->optional()->phoneNumber(),
            'foto_url' => fake()->optional()->imageUrl(),
            'spesialisasi' => fake()->randomElement(self::$jasaNamas),
            'kapasitas_harian' => rand(1, 3),
            'status_kerja' => fake()->randomElement(MekanikStatusKerja::cases()),
        ];
    }
}

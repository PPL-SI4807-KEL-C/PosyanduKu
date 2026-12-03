<?php

namespace Database\Factories;

use App\Models\Kader;
use App\Models\OrangTua;
use App\Models\PendataanPhbs;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PendataanPhbs>
 */
class PendataanPhbsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $indikator = [];
        foreach (array_keys(PendataanPhbs::INDIKATOR) as $nama) {
            $indikator[$nama] = fake()->boolean();
        }

        return [
            'orang_tua_id' => OrangTua::factory(),
            'kader_id' => Kader::factory(),
            'bulan' => fake()->numberBetween(1, 12),
            'tahun' => fake()->numberBetween(2024, (int) date('Y')),
            ...$indikator,
            'jumlah_terpenuhi' => collect($indikator)->filter()->count(),
        ];
    }
}

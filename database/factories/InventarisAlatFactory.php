<?php

namespace Database\Factories;

use App\Models\InventarisAlat;
use App\Models\Posyandu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<InventarisAlat>
 */
class InventarisAlatFactory extends Factory
{
    /**
     * Alat dalam kondisi baik dengan kalibrasi yang masih berlaku.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenis = fake()->randomElement(InventarisAlat::SARAN_JENIS);

        return [
            'posyandu_id' => Posyandu::factory(),
            'nama' => $jenis.' '.fake()->bothify('##??'),
            'jenis' => $jenis,
            'jumlah' => fake()->numberBetween(1, 5),
            'kondisi' => InventarisAlat::KONDISI_BAIK,
            'tanggal_kalibrasi' => fake()->dateTimeBetween('-10 months', '-1 week')->format('Y-m-d'),
        ];
    }

    /**
     * Alat yang rusak.
     */
    public function rusak(): static
    {
        return $this->state(fn (array $attributes) => [
            'kondisi' => InventarisAlat::KONDISI_RUSAK,
        ]);
    }

    /**
     * Alat yang kalibrasi terakhirnya lebih dari satu tahun lalu.
     */
    public function kalibrasiKedaluwarsa(): static
    {
        return $this->state(fn (array $attributes) => [
            'tanggal_kalibrasi' => now()->subMonths(14)->toDateString(),
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Balita;
use App\Models\Kader;
use App\Models\SkriningKpsp;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SkriningKpsp>
 */
class SkriningKpspFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jumlahYa = fake()->numberBetween(0, 10);

        return [
            'balita_id'           => Balita::factory(),
            'kader_id'            => Kader::factory(),
            'tanggal'             => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'kelompok_usia_bulan' => fake()->randomElement(SkriningKpsp::KELOMPOK_USIA),
            'jumlah_ya'           => $jumlahYa,
            'hasil'               => SkriningKpsp::hitungHasil($jumlahYa),
            'catatan'             => fake()->optional()->sentence(),
        ];
    }

    /**
     * Skrining dengan hasil sesuai (9-10 jawaban "ya").
     */
    public function sesuai(): static
    {
        return $this->state(function (array $attributes) {
            $jumlahYa = fake()->numberBetween(9, 10);

            return [
                'jumlah_ya' => $jumlahYa,
                'hasil'     => SkriningKpsp::hitungHasil($jumlahYa),
            ];
        });
    }

    /**
     * Skrining dengan hasil meragukan (7-8 jawaban "ya").
     */
    public function meragukan(): static
    {
        return $this->state(function (array $attributes) {
            $jumlahYa = fake()->numberBetween(7, 8);

            return [
                'jumlah_ya' => $jumlahYa,
                'hasil'     => SkriningKpsp::hitungHasil($jumlahYa),
            ];
        });
    }

    /**
     * Skrining dengan hasil penyimpangan (≤6 jawaban "ya").
     */
    public function penyimpangan(): static
    {
        return $this->state(function (array $attributes) {
            $jumlahYa = fake()->numberBetween(0, 6);

            return [
                'jumlah_ya' => $jumlahYa,
                'hasil'     => SkriningKpsp::hitungHasil($jumlahYa),
            ];
        });
    }
}

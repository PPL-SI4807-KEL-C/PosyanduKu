<?php

namespace Database\Factories;

use App\Models\Posyandu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Posyandu>
 */
class PosyanduFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama' => 'Posyandu '.fake()->unique()->firstName().' '.fake()->numerify('0#'),
            'alamat' => 'Balai Warga RW '.fake()->numerify('0#'),
            'wilayah' => 'Kelurahan '.fake()->city(),
            'status' => Posyandu::STATUS_AKTIF,
        ];
    }

    /**
     * Posyandu yang sudah dinonaktifkan.
     */
    public function nonaktif(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Posyandu::STATUS_NONAKTIF,
        ]);
    }
}

<?php

namespace Database\Factories;

use App\Models\Kader;
use App\Models\Posyandu;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Kader>
 */
class KaderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => function (): int {
                $user = User::factory()->create();
                $user->forceFill(['role' => Kader::ROLE, 'aktif' => true])->save();

                return $user->id;
            },
            'posyandu_id' => Posyandu::factory(),
            'telepon' => fake()->numerify('08##########'),
        ];
    }

    /**
     * Kader dengan akun yang dinonaktifkan.
     */
    public function nonaktif(): static
    {
        return $this->afterCreating(function (Kader $kader) {
            $kader->user->forceFill(['aktif' => false])->save();
        });
    }
}

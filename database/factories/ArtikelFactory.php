<?php

namespace Database\Factories;

use App\Models\Artikel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Artikel>
 */
class ArtikelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'penulis_id' => User::factory(),
            'judul'      => fake()->sentence(6),
            'isi'        => fake()->paragraphs(3, true),
            'kategori'   => fake()->randomElement(Artikel::KATEGORI_LIST),
            'status'     => Artikel::STATUS_DRAFT,
        ];
    }

    /**
     * Artikel yang sudah diterbitkan.
     */
    public function terbit(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Artikel::STATUS_TERBIT,
        ]);
    }

    /**
     * Artikel yang sudah diarsipkan.
     */
    public function arsip(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => Artikel::STATUS_ARSIP,
        ]);
    }
}

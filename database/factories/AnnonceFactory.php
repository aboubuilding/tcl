<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AnnonceFactory extends Factory
{
    public function definition(): array
    {
        $isPublie = $this->faker->boolean(70); // 70% de chance d'être publié

        return [
            'titre' => $this->faker->sentence(6, true),
            'contenu' => $this->faker->paragraphs(3, true),
            'publie' => $isPublie,
            'date_publication' => $isPublie ? $this->faker->dateTimeBetween('-1 year', 'now') : null,
            'etat' => $this->faker->randomElement([0, 1]),
            'created_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    // ==============================
    // STATES UTILES
    // ==============================
    public function publie(): static
    {
        return $this->state(fn () => [
            'publie' => true,
            'date_publication' => now(),
        ]);
    }

    public function nonPublie(): static
    {
        return $this->state(fn () => [
            'publie' => false,
            'date_publication' => null,
        ]);
    }
}






<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FaqFactory extends Factory
{
    public function definition(): array
    {
        return [
            'question' => $this->faker->sentence(8, true),
            'reponse' => $this->faker->paragraphs(2, true),
            'actif' => $this->faker->boolean(80), // 80% chance d'être actif
            'etat' => $this->faker->randomElement([0, 1]),
            'created_at' => $this->faker->dateTimeBetween('-5 years', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    // ==============================
    // STATES UTILES
    // ==============================
    public function actif(): static
    {
        return $this->state(fn () => ['actif' => true, 'etat' => 1]);
    }

    public function inactif(): static
    {
        return $this->state(fn () => ['actif' => false, 'etat' => 0]);
    }
}
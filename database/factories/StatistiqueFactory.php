<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StatistiqueFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement([
                'affaires', 'audiences', 'jugements', 'litiges', 'experts'
            ]),
            'valeur' => $this->faker->numberBetween(0, 1000),
            'date_stat' => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'etat' => $this->faker->randomElement([0, 1]),
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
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
        return $this->state(fn () => ['etat' => 1]);
    }

    public function inactif(): static
    {
        return $this->state(fn () => ['etat' => 0]);
    }
}
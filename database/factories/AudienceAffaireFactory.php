<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AudienceAffaireFactory extends Factory
{
    public function definition(): array
    {
        return [
            'affaire_id' => null, // à remplir lors de la création dans le seeder
            'audience_id' => null, // à remplir lors de la création dans le seeder
            'etat' => $this->faker->randomElement([0, 1]),
            'created_at' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }
}
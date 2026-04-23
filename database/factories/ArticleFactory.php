<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ArticleFactory extends Factory
{
    public function definition(): array
    {
        $titre = $this->faker->sentence(6, true);

        return [
            'titre' => $titre,
            'slug' => Str::slug($titre) . '-' . $this->faker->unique()->numberBetween(1, 1000),
            'contenu' => $this->faker->paragraphs(rand(3, 7), true),
            'publie' => $this->faker->boolean(70), // 70% chance que ce soit publié
            'date_publication' => $this->faker->dateTimeBetween('-2 years', 'now'),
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
    public function publie(): static
    {
        return $this->state(fn () => ['publie' => true, 'date_publication' => now()]);
    }

    public function nonPublie(): static
    {
        return $this->state(fn () => ['publie' => false, 'date_publication' => null]);
    }
}
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TexteJuridiqueFactory extends Factory
{
    public function definition(): array
    {
        $types = ['loi', 'decret', 'arrete', 'ordonnance', 'refere'];
        $type = $this->faker->randomElement($types);
        $numero = $this->faker->optional()->bothify('TEXTE-###-####');

        return [
            'type' => $type,
            'numero' => $numero,
            'titre' => $this->faker->sentence(6, true),
            'description' => $this->faker->optional()->paragraphs(2, true),
            'date_publication' => $this->faker->optional()->dateTimeBetween('-10 years', 'now'),
            'fichier_pdf' => $this->faker->optional()->filePath('public/pdf', '.pdf'),
            'etat' => $this->faker->randomElement([0, 1]),
            'created_at' => $this->faker->dateTimeBetween('-10 years', 'now'),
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
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Affaire;
use App\Models\Juge;

class JugementFactory extends Factory
{
    public function definition(): array
    {
        $affaireIds = Affaire::pluck('id')->toArray();
        $jugeIds = Juge::pluck('id')->toArray();

        return [
            'affaire_id' => $this->faker->optional()->randomElement($affaireIds),
            'juge_id' => $this->faker->optional()->randomElement($jugeIds),
            'date_jugement' => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'decision' => $this->faker->paragraph(3),
            'resume' => $this->faker->optional()->paragraph(1),
            'fichier_pdf' => $this->faker->optional()->filePath(), // Chemin vers un fichier fictif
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

    /**
     * Associer un jugement à une affaire spécifique
     */
    public function avecAffaire(int $affaireId): static
    {
        return $this->state(fn () => ['affaire_id' => $affaireId]);
    }

    /**
     * Associer un jugement à un juge spécifique
     */
    public function avecJuge(int $jugeId): static
    {
        return $this->state(fn () => ['juge_id' => $jugeId]);
    }
}
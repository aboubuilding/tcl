<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Juge;
use App\Models\Greffier;

class AudienceFactory extends Factory
{
    public function definition(): array
    {
        $jugeIds = Juge::pluck('id')->toArray();
        $greffierIds = Greffier::pluck('id')->toArray();

        return [
            'date_audience' => $this->faker->dateTimeBetween('-1 years', '+1 years')->format('Y-m-d'),
            'heure' => $this->faker->time('H:i:s'),
            'salle' => $this->faker->optional()->word(),
            'juge_id' => $this->faker->optional()->randomElement($jugeIds),
            'greffier_id' => $this->faker->optional()->randomElement($greffierIds),
            'observation' => $this->faker->optional()->sentence(10),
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
     * Associer une audience à un juge et/ou greffier spécifique
     */
    public function avecJuge(int $jugeId): static
    {
        return $this->state(fn () => ['juge_id' => $jugeId]);
    }

    public function avecGreffier(int $greffierId): static
    {
        return $this->state(fn () => ['greffier_id' => $greffierId]);
    }
}
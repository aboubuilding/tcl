<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Juge;


class JugeFactory extends Factory
{

    protected $model = Juge::class;

    public function definition(): array
    {
        // Spécialités judiciaires réalistes
        $specialites = [
            'Droit civil',
            'Droit penal',
            'Droit commercial',
            'Droit du travail',
            'Droit administratif',
            'Droit de la famille',
            'Droit fiscal',
            'Droit immobilier',
            'Droit international',
            'Droit des affaires',
        ];

        $nom = $this->faker->lastName();
        $prenom = $this->faker->firstName();

        return [
            'nom' => $nom,
            'prenom' => $prenom,

            'telephone' => $this->faker->optional()->phoneNumber(),

            //'email' => $this->faker->optional()->unique()->safeEmail(),
            'email' => $this->faker->optional()->passthrough($this->faker->unique()->safeEmail()),

            'specialite' => $this->faker->optional()->randomElement($specialites),

            // Date cohérente : nomination dans le passé
            'date_nommination' => $this->faker->optional()->dateTimeBetween('-20 years', '-1 year'),

            'actif' => $this->faker->boolean(80), // 80% actifs

            'etat' => $this->faker->randomElement([0, 1]),

            'created_at' => $this->faker->dateTimeBetween('-5 years', 'now'),

            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    // ==============================
    // STATES (très utiles)
    // ==============================

    public function actif(): static
    {
        return $this->state(fn () => [
            'actif' => true,
            'etat' => 1,
        ]);
    }

    public function inactif(): static
    {
        return $this->state(fn () => [
            'actif' => false,
            'etat' => 0,
        ]);
    }

    public function penal(): static
    {
        return $this->state(fn () => [
            'specialite' => 'Droit penal',
        ]);
    }

    public function civil(): static
    {
        return $this->state(fn () => [
            'specialite' => 'Droit civil',
        ]);
    }
}
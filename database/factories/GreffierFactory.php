<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Greffier;

class GreffierFactory extends Factory
{
    protected $model = Greffier::class;
    
    public function definition(): array
    {
        $nom = $this->faker->lastName();
        $prenom = $this->faker->firstName();

        return [
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $this->faker->optional()->phoneNumber(),
            //'email' => $this->faker->optional()->unique()->safeEmail(),
            //'email' => $this->faker->optional()->passthrough($this->faker->unique()->safeEmail()),
            'email' => $this->faker->boolean(70)
    ? $this->faker->unique()->safeEmail()
    : null,
            'actif' => $this->faker->boolean(90), // majoritairement actifs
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
}
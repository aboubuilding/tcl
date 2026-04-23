<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Mot de passe par défaut (hashé)
     */
    protected static ?string $password = null;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => fake()->randomElement([
                'admin',
                'greffier',
                'juge',
                'secretaire'
            ]),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * =========================
     * STATES (très utile pour ton projet)
     * =========================
     */

    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'admin',
        ]);
    }

    public function greffier(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'greffier',
        ]);
    }

    public function juge(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => 'juge',
        ]);
    }
}
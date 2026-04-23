<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TypeAffaireFactory extends Factory
{
    public function definition(): array
    {
        // Liste métier réaliste (évite incohérences)
        $types = [
            'Civile',
            'Pénale',
            'Commerciale',
            'Sociale',
            'Administrative',
            'Familiale',
            'Fiscale',
            'Immobilière',
            'Constitutionnelle',
            'Internationale',
        ];

        $descriptions = [
            'Civile' => 'Litiges entre personnes physiques ou morales de droit privé.',
            'Pénale' => 'Infractions à la loi pénale et poursuites judiciaires.',
            'Commerciale' => 'Contentieux entre commerçants et sociétés.',
            'Sociale' => 'Litiges liés au droit du travail.',
            'Administrative' => 'Contentieux avec l’administration publique.',
            'Familiale' => 'Affaires de divorce, succession et garde d’enfants.',
            'Fiscale' => 'Litiges relatifs aux impôts et taxes.',
            'Immobilière' => 'Conflits liés aux biens immobiliers.',
            'Constitutionnelle' => 'Questions liées à la constitution.',
            'Internationale' => 'Litiges entre parties de différents pays.',
        ];

        $nom = $this->faker->unique()->randomElement($types);

        return [
            'nom' => $nom,
            'description' => $descriptions[$nom] ?? $this->faker->paragraph(),
            'etat' => $this->faker->randomElement([0, 1]),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    // ==============================
    // STATES (utile en pratique)
    // ==============================

    public function actif(): static
    {
        return $this->state(fn () => [
            'etat' => 1,
        ]);
    }

    public function inactif(): static
    {
        return $this->state(fn () => [
            'etat' => 0,
        ]);
    }
}
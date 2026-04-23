<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\TypeAffaire;

class AffaireFactory extends Factory
{
    public function definition(): array
    {
        // Génération d'un numéro de dossier réaliste
        $annee = $this->faker->numberBetween(2020, now()->year);
        $numero = $this->faker->unique()->numberBetween(1, 9999);
        $numDossier = sprintf('%d/%04d', $annee, $numero);

        // Statuts possibles
        $statut = $this->faker->randomElement([
            'en cours',
            'jugee',
            'archivee'
        ]);

        // Date de dépôt cohérente
        $dateDepot = $this->faker->dateTimeBetween('-3 years', 'now');

        return [
            'num_dossier' => $numDossier,

            // ⚠️ IMPORTANT : correspond à ta migration
            'type_affaires_id' => TypeAffaire::inRandomOrder()->first()->id 
                ?? TypeAffaire::factory(),

            'demandeur' => $this->faker->name(),
            'defendeur' => $this->faker->name(),

            'date_depot' => $dateDepot,

            'statut' => $statut,

            'etat' => $this->faker->randomElement([0, 1]),

            'created_at' => $dateDepot,
            'updated_at' => $this->faker->dateTimeBetween($dateDepot, 'now'),
        ];
    }

    // ==============================
    // STATES (TRÈS UTILES)
    // ==============================

    public function enCours(): static
    {
        return $this->state(fn () => [
            'statut' => 'en cours',
        ]);
    }

    public function jugee(): static
    {
        return $this->state(fn () => [
            'statut' => 'jugee',
        ]);
    }

    public function archivee(): static
    {
        return $this->state(fn () => [
            'statut' => 'archivee',
        ]);
    }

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
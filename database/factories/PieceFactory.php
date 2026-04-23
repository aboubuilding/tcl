<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Affaire;

class PieceFactory extends Factory
{
    public function definition(): array
    {
        // Associer éventuellement à une affaire existante
        $affaireIds = Affaire::pluck('id')->toArray();

        return [
            'affaire_id' => $this->faker->optional()->randomElement($affaireIds),
            'nom_piece' => $this->faker->sentence(3),
            'fichier_pdf' => $this->faker->fileExtension() === 'pdf'
                ? $this->faker->filePath()  // chemin fictif
                : 'document_' . $this->faker->unique()->numberBetween(1, 1000) . '.pdf',
            'etat' => $this->faker->randomElement([0, 1]),
            'created_at' => $this->faker->dateTimeBetween('-3 years', 'now'),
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
     * Associer une pièce à une affaire spécifique
     */
    public function avecAffaire(int $affaireId): static
    {
        return $this->state(fn () => ['affaire_id' => $affaireId]);
    }
}
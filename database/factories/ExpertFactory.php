<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Expert;

class ExpertFactory extends Factory
{
    protected $model = Expert::class;
    
    public function definition(): array
    {
        // Domaines d'expertise judiciaire structurés
        $domaines = [
            'Médical' => [
                'Médecine légale',
                'Psychiatrie',
                'Psychologie',
                'Toxicologie',
                'Génétique',
            ],
            'Technique' => [
                'Informatique forensique',
                'Télécommunications',
                'Génie civil',
                'Architecture',
                'Topographie',
            ],
            'Financier' => [
                'Comptabilité judiciaire',
                'Audit',
                'Fiscalité',
                'Banque et finance',
                'Assurances',
            ],
            'Scientifique' => [
                'Analyse ADN',
                'Balistique',
                'Chimie analytique',
                'Incendie et explosions',
            ],
            'Juridique' => [
                'Droit civil',
                'Droit pénal',
                'Droit commercial',
                'Droit immobilier',
            ],
            'Divers' => [
                'Expertise automobile',
                'Expertise agricole',
                'Traduction assermentée',
                'Œuvres d’art',
            ],
        ];

        // Sélection d’un domaine
        $categorie = $this->faker->randomElement(array_keys($domaines));
        $domaine = $this->faker->randomElement($domaines[$categorie]);

        $nom = $this->faker->lastName();
        $prenom = $this->faker->firstName();

        return [
            'nom' => $nom,
            'prenom' => $prenom,

            'domaine_expertise' => $domaine,

            'telephone' => $this->faker->optional()->phoneNumber(),

            //'email' => $this->faker->optional()->unique()->safeEmail(),
            'email' => $this->faker->optional()->passthrough($this->faker->unique()->safeEmail()),

            'actif' => $this->faker->boolean(85), // majorité actifs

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

    public function medical(): static
    {
        return $this->state(fn () => [
            'domaine_expertise' => 'Médecine légale',
        ]);
    }

    public function informatique(): static
    {
        return $this->state(fn () => [
            'domaine_expertise' => 'Informatique forensique',
        ]);
    }

    public function financier(): static
    {
        return $this->state(fn () => [
            'domaine_expertise' => 'Comptabilité judiciaire',
        ]);
    }
}
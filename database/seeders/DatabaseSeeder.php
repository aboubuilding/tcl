<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

// Models
use App\Models\User;
use App\Models\TypeAffaire;
use App\Models\Affaire;
use App\Models\Juge;
use App\Models\Greffier;
use App\Models\Audience;
use App\Models\AudienceAffaire;
use App\Models\Jugement;
use App\Models\Piece;
use App\Models\Statistique;
use App\Models\Annonce;
use App\Models\FAQ;
use App\Models\Expert;
use App\Models\TexteJuridique;
use App\Models\Article;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // -------------------------
        // Créer des utilisateurs
        // -------------------------
        User::factory(10)->create();

        // -------------------------
        // Créer des types d'affaires
        // -------------------------
        TypeAffaire::factory(10)->create();

        // -------------------------
        // Créer des affaires
        // -------------------------
        Affaire::factory(30)->create();

        // -------------------------
        // Créer des juges
        // -------------------------
        Juge::factory(10)->create();

        // -------------------------
        // Créer des greffiers
        // -------------------------
        Greffier::factory(10)->create();

        // -------------------------
        // Créer des audiences
        // -------------------------
        Audience::factory(20)->create();

        // -------------------------
        // Créer des relations audience-affaire
        // -------------------------
        AudienceAffaire::factory(40)->create();

        // -------------------------
        // Créer des jugements
        // -------------------------
        Jugement::factory(20)->create();

        // -------------------------
        // Créer des pièces pour les affaires
        // -------------------------
        Piece::factory(50)->create();

        // -------------------------
        // Créer des statistiques
        // -------------------------
        Statistique::factory(30)->create();

        // -------------------------
        // Créer des experts
        // -------------------------
        Expert::factory(15)->create();

        // -------------------------
        // Créer des annonces
        // -------------------------
        Annonce::factory(20)->create();

        // -------------------------
        // Créer des FAQs
        // -------------------------
        FAQ::factory(15)->create();

        // -------------------------
        // Créer des textes juridiques (lois, décrets, arrêtés, ordonnances, référés)
        // -------------------------
        TexteJuridique::factory(20)->create();

        // -------------------------
        // Créer des articles
        // -------------------------
        Article::factory(25)->create();

        // -------------------------
        // Créer des affaires avec toutes les relations
        // -------------------------
        Affaire::all()->each(function ($affaire) {
            // Ajouter des audiences pour cette affaire
            $audiences = Audience::factory(rand(1, 3))->create();
            foreach ($audiences as $audience) {
                AudienceAffaire::factory()->create([
                    'affaire_id' => $affaire->id,
                    'audience_id' => $audience->id,
                ]);
            }

            // Ajouter des jugements
            Jugement::factory(rand(0, 2))->create([
                'affaire_id' => $affaire->id,
                'juge_id' => Juge::inRandomOrder()->first()->id,
            ]);

            // Ajouter des pièces
            Piece::factory(rand(1, 5))->create([
                'affaire_id' => $affaire->id,
            ]);

            // Mettre à jour l'affaire avec un type d'affaire
            $affaire->update([
                'type_affaires_id' => TypeAffaire::inRandomOrder()->first()->id,
            ]);
        });
    }
}
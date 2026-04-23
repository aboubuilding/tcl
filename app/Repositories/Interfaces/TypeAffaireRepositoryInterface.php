<?php

namespace App\Repositories\Interfaces;

use App\Models\TypeAffaire;

interface TypeAffaireRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupère tous les types d'affaires valides (etat = 1)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getValides();

    /**
     * Récupère un type d'affaire par son nom
     *
     * @param string $nom
     * @return TypeAffaire|null
     */
    public function getByNom(string $nom);
}
<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;

interface PieceRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupère toutes les pièces valides (etat = 1)
     *
     * @return Collection
     */
    public function getValides(): Collection;

    /**
     * Récupère toutes les pièces d'une affaire spécifique
     *
     * @param int $affaireId
     * @return Collection
     */
    public function getByAffaire(int $affaireId): Collection;
}
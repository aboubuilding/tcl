<?php

namespace App\Repositories\Interfaces;

use App\Models\Statistique;

interface StatistiqueRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupère toutes les statistiques valides (etat = 1)
     *
     * @return \Illuminate\Support\Collection
     */
    public function getValides();

    /**
     * Récupère les statistiques par type
     *
     * @param string $type
     * @return \Illuminate\Support\Collection
     */
    public function getByType(string $type);

    /**
     * Récupère les statistiques d'une date spécifique
     *
     * @param string $dateStat
     * @return \Illuminate\Support\Collection
     */
    public function getByDate(string $dateStat);
}
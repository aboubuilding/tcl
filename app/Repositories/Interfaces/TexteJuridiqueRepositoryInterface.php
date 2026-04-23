<?php

namespace App\Repositories\Interfaces;

use App\Repositories\Interfaces\BaseRepositoryInterface;

interface TexteJuridiqueRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupère les textes juridiques valides (etat = 1)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getValides();

    /**
     * Récupère les textes juridiques par type
     *
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByType(string $type);

    /**
     * Récupère les textes juridiques publiés à une date spécifique
     *
     * @param string $date
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByDate(string $date);
}
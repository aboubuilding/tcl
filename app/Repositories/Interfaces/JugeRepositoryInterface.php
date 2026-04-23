<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Juge;

interface JugeRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer tous les juges actifs
     */
    public function getActifs(): Collection;

    /**
     * Récupérer les juges valides (etat = 1)
     */
    public function getValides(): Collection;

    /**
     * Récupérer les juges actifs et valides
     */
    public function getActifsEtValides(): Collection;

    /**
     * Filtrer par spécialité
     */
    public function findBySpecialite(string $specialite): Collection;

    /**
     * Rechercher un juge (nom, prénom, email)
     */
    public function search(string $term): Collection;

    /**
     * Paginer les juges avec filtres
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Récupérer un juge avec ses audiences
     */
    public function getWithAudiences(int $id): Juge;

    /**
     * Récupérer un juge avec ses jugements
     */
    public function getWithJugements(int $id): Juge;

    /**
     * Récupérer les juges disponibles à une date donnée
     */
    public function getDisponiblesParDate(string $date): Collection;

    /**
     * Compter le nombre de juges actifs
     */
    public function countActifs(): int;

    /**
     * Statistiques : nombre de jugements par juge
     */
    public function getStatistiquesJugements(): array;
}
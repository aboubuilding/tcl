<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Greffier;

interface GreffierRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les greffiers actifs
     */
    public function getActifs(): Collection;

    /**
     * Récupérer les greffiers valides
     */
    public function getValides(): Collection;

    /**
     * Récupérer les greffiers actifs et valides
     */
    public function getActifsValides(): Collection;

    /**
     * Récupérer les greffiers inactifs
     */
    public function getInactifs(): Collection;

    /**
     * Rechercher un greffier (nom, prénom, email)
     */
    public function search(string $term): Collection;

    /**
     * Trouver un greffier par email
     */
    public function findByEmail(string $email): ?Greffier;

    /**
     * Récupérer les greffiers avec leurs audiences
     */
    public function getWithAudiences(): Collection;

    /**
     * Récupérer un greffier avec ses audiences
     */
    public function getWithAudiencesById(int $id): Greffier;

    /**
     * Activer un greffier
     */
    public function activer(int $id): Greffier;

    /**
     * Désactiver un greffier
     */
    public function desactiver(int $id): Greffier;

    /**
     * Paginer avec filtres dynamiques
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Compter les greffiers actifs
     */
    public function countActifs(): int;

    /**
     * Statistiques : nombre de greffiers actifs vs inactifs
     */
    public function getStatistiques(): array;
}
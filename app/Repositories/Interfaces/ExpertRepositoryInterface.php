<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Expert;

interface ExpertRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les experts actifs
     */
    public function getActifs(): Collection;

    /**
     * Récupérer les experts valides
     */
    public function getValides(): Collection;

    /**
     * Récupérer les experts actifs et valides
     */
    public function getActifsValides(): Collection;

    /**
     * Récupérer les experts inactifs
     */
    public function getInactifs(): Collection;

    /**
     * Récupérer les experts par domaine d’expertise
     */
    public function getByDomaine(string $domaine): Collection;

    /**
     * Rechercher un expert (nom, prénom, domaine)
     */
    public function search(string $term): Collection;

    /**
     * Trouver un expert par email
     */
    public function findByEmail(string $email): ?Expert;

    /**
     * Activer un expert
     */
    public function activer(int $id): Expert;

    /**
     * Désactiver un expert
     */
    public function desactiver(int $id): Expert;

    /**
     * Paginer avec filtres dynamiques
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Compter les experts actifs
     */
    public function countActifs(): int;

    /**
     * Statistiques : experts par domaine
     */
    public function getStatistiquesParDomaine(): array;
}
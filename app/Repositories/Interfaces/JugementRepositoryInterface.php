<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Jugement;

interface JugementRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les jugements valides
     */
    public function getValides(): Collection;

    /**
     * Récupérer les jugements par affaire
     */
    public function getByAffaire(int $affaireId): Collection;

    /**
     * Récupérer les jugements par juge
     */
    public function getByJuge(int $jugeId): Collection;

    /**
     * Récupérer les jugements récents
     */
    public function getRecents(int $limit = 10): Collection;

    /**
     * Rechercher un jugement (décision, résumé)
     */
    public function search(string $term): Collection;

    /**
     * Récupérer les jugements avec relations (affaire + juge)
     */
    public function getWithRelations(): Collection;

    /**
     * Récupérer un jugement avec relations
     */
    public function getWithRelationsById(int $id): Jugement;

    /**
     * Récupérer les jugements entre deux dates
     */
    public function getBetweenDates(string $dateDebut, string $dateFin): Collection;

    /**
     * Récupérer les jugements avec fichier PDF
     */
    public function getWithPdf(): Collection;

    /**
     * Paginer avec filtres dynamiques
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Compter tous les jugements
     */
    public function count(): int;

    /**
     * Compter les jugements valides
     */
    public function countValides(): int;

    /**
     * Statistiques par juge
     */
    public function getStatistiquesParJuge(): array;

    /**
     * Statistiques par affaire
     */
    public function getStatistiquesParAffaire(): array;
}
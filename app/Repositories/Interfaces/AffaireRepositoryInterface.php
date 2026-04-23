<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Affaire;

interface AffaireRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer toutes les affaires valides
     */
    public function getValides(): Collection;

    /**
     * Récupérer les affaires par statut
     * (ex: en_cours, jugée, rejetée, etc.)
     */
    public function findByStatut(string $statut): Collection;

    /**
     * Récupérer les affaires par type
     */
    public function findByType(int $typeAffaireId): Collection;

    /**
     * Rechercher une affaire (num dossier, demandeur, défendeur)
     */
    public function search(string $term): Collection;

    /**
     * Paginer avec filtres dynamiques
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Récupérer une affaire avec ses relations principales
     */
    public function getFullDetails(int $id): Affaire;

    /**
     * Récupérer les affaires avec leurs audiences
     */
    public function getWithAudiences(int $id): Affaire;

    /**
     * Récupérer les affaires avec leurs pièces
     */
    public function getWithPieces(int $id): Affaire;

    /**
     * Récupérer les affaires avec leurs jugements
     */
    public function getWithJugements(int $id): Affaire;

    /**
     * Récupérer les affaires d'une audience donnée
     */
    public function getByAudience(int $audienceId): Collection;

    /**
     * Attacher une affaire à une audience
     */
    public function attachToAudience(int $affaireId, int $audienceId): void;

    /**
     * Détacher une affaire d'une audience
     */
    public function detachFromAudience(int $affaireId, int $audienceId): void;

    /**
     * Récupérer les affaires déposées entre deux dates
     */
    public function getBetweenDates(string $dateDebut, string $dateFin): Collection;

    /**
     * Compter les affaires par statut
     */
    public function countByStatut(string $statut): int;

    /**
     * Statistiques : nombre d'affaires par type
     */
    public function getStatistiquesParType(): array;

    /**
     * Statistiques : nombre d'affaires par mois
     */
    public function getStatistiquesParMois(): array;
}
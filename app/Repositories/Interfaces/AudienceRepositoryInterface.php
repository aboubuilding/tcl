<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Audience;

interface AudienceRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les audiences actives
     */
    public function getActives(): Collection;

    /**
     * Récupérer les audiences à venir
     */
    public function getAVenir(): Collection;

    /**
     * Récupérer les audiences passées
     */
    public function getPassees(): Collection;

    /**
     * Récupérer les audiences du jour
     */
    public function getToday(): Collection;

    /**
     * Récupérer les audiences par juge
     */
    public function getByJuge(int $jugeId): Collection;

    /**
     * Récupérer les audiences par greffier
     */
    public function getByGreffier(int $greffierId): Collection;

    /**
     * Récupérer les audiences par salle
     */
    public function getBySalle(string $salle): Collection;

    /**
     * Récupérer les audiences entre deux dates
     */
    public function getBetweenDates(string $dateDebut, string $dateFin): Collection;

    /**
     * Rechercher une audience (salle, observation)
     */
    public function search(string $term): Collection;

    /**
     * Paginer avec filtres dynamiques
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Attacher une affaire à une audience
     */
    public function attachAffaire(int $audienceId, int $affaireId): void;

    /**
     * Détacher une affaire d’une audience
     */
    public function detachAffaire(int $audienceId, int $affaireId): void;

    /**
     * Synchroniser les affaires d’une audience
     */
    public function syncAffaires(int $audienceId, array $affaireIds): void;

    /**
     * Compter les audiences
     */
    public function count(): int;

    /**
     * Statistiques des audiences par mois
     */
    public function getStatistiquesParMois(): array;
}
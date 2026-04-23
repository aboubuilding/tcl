<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\AudienceAffaire;

interface AudienceAffaireRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les relations actives
     */
    public function getActifs(): Collection;

    /**
     * Récupérer les affaires d’une audience
     */
    public function getAffairesByAudience(int $audienceId): Collection;

    /**
     * Récupérer les audiences d’une affaire
     */
    public function getAudiencesByAffaire(int $affaireId): Collection;

    /**
     * Vérifier si une relation existe
     */
    public function exists(int $affaireId, int $audienceId): bool;

    /**
     * Lier une affaire à une audience
     */
    public function attach(int $affaireId, int $audienceId, int $etat = 1): AudienceAffaire;

    /**
     * Délier une affaire d’une audience
     */
    public function detach(int $affaireId, int $audienceId): bool;

    /**
     * Mettre à jour l’état d’une relation
     */
    public function updateEtat(int $affaireId, int $audienceId, int $etat): bool;

    /**
     * Récupérer les relations par état
     */
    public function getByEtat(int $etat): Collection;

    /**
     * Paginer avec filtres
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Compter les relations
     */
    public function count(): int;

    /**
     * Statistiques : nombre d’affaires par audience
     */
    public function countAffairesByAudience(int $audienceId): int;
}
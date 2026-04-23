<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Annonce;

interface AnnonceRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les annonces actives
     */
    public function getActives(): Collection;

    /**
     * Récupérer les annonces publiées
     */
    public function getPubliees(): Collection;

    /**
     * Récupérer les annonces actives et publiées
     */
    public function getPublieesActives(): Collection;

    /**
     * Récupérer les annonces non publiées
     */
    public function getNonPubliees(): Collection;

    /**
     * Publier une annonce
     */
    public function publier(int $id): Annonce;

    /**
     * Dépublier une annonce
     */
    public function depublier(int $id): Annonce;

    /**
     * Programmer une publication (date future)
     */
    public function programmerPublication(int $id, string $date): Annonce;

    /**
     * Rechercher une annonce (titre, contenu)
     */
    public function search(string $term): Collection;

    /**
     * Paginer avec filtres
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Récupérer les annonces publiées entre deux dates
     */
    public function getBetweenDates(string $dateDebut, string $dateFin): Collection;

    /**
     * Récupérer les dernières annonces publiées
     */
    public function getLatest(int $limit = 5): Collection;

    /**
     * Compter les annonces publiées
     */
    public function countPubliees(): int;

    /**
     * Statistiques : annonces par mois
     */
    public function getStatistiquesParMois(): array;
}
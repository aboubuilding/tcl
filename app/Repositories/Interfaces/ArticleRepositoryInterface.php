<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Article;

interface ArticleRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les articles actifs
     */
    public function getActifs(): Collection;

    /**
     * Récupérer les articles publiés
     */
    public function getPublies(): Collection;

    /**
     * Récupérer les articles actifs et publiés
     */
    public function getPubliesActifs(): Collection;

    /**
     * Récupérer les articles non publiés (brouillons)
     */
    public function getNonPublies(): Collection;

    /**
     * Trouver un article par son slug
     */
    public function findBySlug(string $slug): ?Article;

    /**
     * Publier un article immédiatement
     */
    public function publier(int $id): Article;

    /**
     * Dépublier un article
     */
    public function depublier(int $id): Article;

    /**
     * Programmer la publication d’un article
     */
    public function programmerPublication(int $id, string $date): Article;

    /**
     * Rechercher un article (titre, contenu)
     */
    public function search(string $term): Collection;

    /**
     * Paginer avec filtres dynamiques
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Récupérer les articles publiés entre deux dates
     */
    public function getBetweenDates(string $dateDebut, string $dateFin): Collection;

    /**
     * Récupérer les derniers articles publiés
     */
    public function getLatest(int $limit = 5): Collection;

    /**
     * Compter les articles publiés
     */
    public function countPublies(): int;

    /**
     * Statistiques : articles publiés par mois
     */
    public function getStatistiquesParMois(): array;
}
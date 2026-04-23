<?php

namespace App\Repositories\Interfaces;

use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use App\Models\Faq;

interface FaqRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Récupérer les FAQs actives
     */
    public function getActives(): Collection;

    /**
     * Récupérer les FAQs valides
     */
    public function getValides(): Collection;

    /**
     * Récupérer les FAQs actives et valides
     */
    public function getActivesValides(): Collection;

    /**
     * Récupérer les FAQs inactives
     */
    public function getInactives(): Collection;

    /**
     * Rechercher une FAQ (question, réponse)
     */
    public function search(string $term): Collection;

    /**
     * Activer une FAQ
     */
    public function activer(int $id): Faq;

    /**
     * Désactiver une FAQ
     */
    public function desactiver(int $id): Faq;

    /**
     * Paginer avec filtres dynamiques
     */
    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator;

    /**
     * Compter les FAQs actives
     */
    public function countActives(): int;

    /**
     * Statistiques : nombre de FAQs actives vs inactives
     */
    public function getStatistiques(): array;
}
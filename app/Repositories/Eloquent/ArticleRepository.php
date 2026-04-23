<?php

namespace App\Repositories\Eloquent;

use App\Models\Article;
use App\Repositories\Interfaces\ArticleRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class ArticleRepository implements ArticleRepositoryInterface
{
    protected Article $model;

    public function __construct(Article $model)
    {
        $this->model = $model;
    }

    /*
    |--------------------------------------------------------------------------
    | CRUD (BaseRepositoryInterface)
    |--------------------------------------------------------------------------
    */

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): Article
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Article
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Article
    {
        $article = $this->find($id);
        $article->update($data);
        return $article;
    }

    public function delete(int $id): bool
    {
        return $this->find($id)->delete();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model->paginate($perPage);
    }

    /*
    |--------------------------------------------------------------------------
    | MÉTIER
    |--------------------------------------------------------------------------
    */

    public function getActifs(): Collection
    {
        return $this->model->actif()->get();
    }

    public function getPublies(): Collection
    {
        return $this->model
            ->publie()
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->get();
    }

    public function getPubliesActifs(): Collection
    {
        return $this->model
            ->actif()
            ->publie()
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->get();
    }

    public function getNonPublies(): Collection
    {
        return $this->model
            ->where(function ($q) {
                $q->where('publie', false)
                  ->orWhereNull('date_publication');
            })
            ->get();
    }

    public function findBySlug(string $slug): ?Article
    {
        return $this->model
            ->where('slug', $slug)
            ->first();
    }

    public function publier(int $id): Article
    {
        $article = $this->find($id);

        $article->update([
            'publie' => true,
            'date_publication' => now(),
        ]);

        return $article;
    }

    public function depublier(int $id): Article
    {
        $article = $this->find($id);

        $article->update([
            'publie' => false,
        ]);

        return $article;
    }

    public function programmerPublication(int $id, string $date): Article
    {
        $article = $this->find($id);

        $article->update([
            'publie' => true,
            'date_publication' => Carbon::parse($date),
        ]);

        return $article;
    }

    public function search(string $term): Collection
    {
        return $this->model
            ->where(function ($query) use ($term) {
                $query->where('titre', 'like', "%{$term}%")
                      ->orWhere('contenu', 'like', "%{$term}%");
            })
            ->get();
    }

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['etat'])) {
            $query->where('etat', $filters['etat']);
        }

        if (isset($filters['publie'])) {
            $query->where('publie', $filters['publie']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('titre', 'like', "%{$filters['search']}%")
                  ->orWhere('contenu', 'like', "%{$filters['search']}%");
            });
        }

        if (!empty($filters['date_debut']) && !empty($filters['date_fin'])) {
            $query->whereBetween('date_publication', [
                $filters['date_debut'],
                $filters['date_fin']
            ]);
        }

        return $query->orderByDesc('date_publication')->paginate($perPage);
    }

    public function getBetweenDates(string $dateDebut, string $dateFin): Collection
    {
        return $this->model
            ->whereBetween('date_publication', [$dateDebut, $dateFin])
            ->get();
    }

    public function getLatest(int $limit = 5): Collection
    {
        return $this->model
            ->publie()
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->orderByDesc('date_publication')
            ->limit($limit)
            ->get();
    }

    public function countPublies(): int
    {
        return $this->model
            ->publie()
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->count();
    }

    public function getStatistiquesParMois(): array
    {
        return $this->model
            ->selectRaw('YEAR(date_publication) as annee, MONTH(date_publication) as mois, COUNT(*) as total')
            ->whereNotNull('date_publication')
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get()
            ->toArray();
    }
}
<?php

namespace App\Repositories\Eloquent;

use App\Models\Annonce;
use App\Repositories\Interfaces\AnnonceRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class AnnonceRepository implements AnnonceRepositoryInterface
{
    protected Annonce $model;

    public function __construct(Annonce $model)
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

    public function find(int $id): Annonce
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Annonce
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Annonce
    {
        $annonce = $this->find($id);
        $annonce->update($data);
        return $annonce;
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

    public function getActives(): Collection
    {
        return $this->model->actif()->get();
    }

    public function getPubliees(): Collection
    {
        return $this->model
            ->publie()
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->get();
    }

    public function getPublieesActives(): Collection
    {
        return $this->model
            ->actif()
            ->publie()
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->get();
    }

    public function getNonPubliees(): Collection
    {
        return $this->model
            ->where('publie', false)
            ->orWhereNull('date_publication')
            ->get();
    }

    public function publier(int $id): Annonce
    {
        $annonce = $this->find($id);

        $annonce->update([
            'publie' => true,
            'date_publication' => now(),
        ]);

        return $annonce;
    }

    public function depublier(int $id): Annonce
    {
        $annonce = $this->find($id);

        $annonce->update([
            'publie' => false,
        ]);

        return $annonce;
    }

    public function programmerPublication(int $id, string $date): Annonce
    {
        $annonce = $this->find($id);

        $annonce->update([
            'publie' => true,
            'date_publication' => Carbon::parse($date),
        ]);

        return $annonce;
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

    public function countPubliees(): int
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
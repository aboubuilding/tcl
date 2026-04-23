<?php

namespace App\Repositories\Eloquent;

use App\Models\Expert;
use App\Repositories\Interfaces\ExpertRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ExpertRepository implements ExpertRepositoryInterface
{
    protected Expert $model;

    public function __construct(Expert $model)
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

    public function find(int $id): Expert
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Expert
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Expert
    {
        $expert = $this->find($id);
        $expert->update($data);
        return $expert;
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

    public function getValides(): Collection
    {
        return $this->model->valide()->get();
    }

    public function getActifsValides(): Collection
    {
        return $this->model
            ->actif()
            ->valide()
            ->get();
    }

    public function getInactifs(): Collection
    {
        return $this->model
            ->where('actif', false)
            ->get();
    }

    public function getByDomaine(string $domaine): Collection
    {
        return $this->model
            ->where('domaine_expertise', 'like', "%{$domaine}%")
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model
            ->where(function ($query) use ($term) {
                $query->where('nom', 'like', "%{$term}%")
                      ->orWhere('prenom', 'like', "%{$term}%")
                      ->orWhere('domaine_expertise', 'like', "%{$term}%");
            })
            ->get();
    }

    public function findByEmail(string $email): ?Expert
    {
        return $this->model
            ->where('email', $email)
            ->first();
    }

    public function activer(int $id): Expert
    {
        $expert = $this->find($id);

        $expert->update([
            'actif' => true,
            'etat' => 1,
        ]);

        return $expert;
    }

    public function desactiver(int $id): Expert
    {
        $expert = $this->find($id);

        $expert->update([
            'actif' => false,
        ]);

        return $expert;
    }

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['actif'])) {
            $query->where('actif', $filters['actif']);
        }

        if (isset($filters['etat'])) {
            $query->where('etat', $filters['etat']);
        }

        if (!empty($filters['domaine'])) {
            $query->where('domaine_expertise', 'like', "%{$filters['domaine']}%");
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('nom', 'like', "%{$filters['search']}%")
                  ->orWhere('prenom', 'like', "%{$filters['search']}%")
                  ->orWhere('domaine_expertise', 'like', "%{$filters['search']}%");
            });
        }

        return $query->orderBy('nom')->paginate($perPage);
    }

    public function countActifs(): int
    {
        return $this->model->actif()->count();
    }

    public function getStatistiquesParDomaine(): array
    {
        return $this->model
            ->selectRaw('domaine_expertise, COUNT(*) as total')
            ->groupBy('domaine_expertise')
            ->orderByDesc('total')
            ->get()
            ->toArray();
    }
}
<?php

namespace App\Repositories\Eloquent;

use App\Models\Greffier;
use App\Repositories\Interfaces\GreffierRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GreffierRepository implements GreffierRepositoryInterface
{
    protected Greffier $model;

    public function __construct(Greffier $model)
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

    public function find(int $id): Greffier
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Greffier
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Greffier
    {
        $greffier = $this->find($id);
        $greffier->update($data);
        return $greffier;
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

    public function search(string $term): Collection
    {
        return $this->model
            ->where(function ($query) use ($term) {
                $query->where('nom', 'like', "%{$term}%")
                      ->orWhere('prenom', 'like', "%{$term}%")
                      ->orWhere('email', 'like', "%{$term}%");
            })
            ->get();
    }

    public function findByEmail(string $email): ?Greffier
    {
        return $this->model
            ->where('email', $email)
            ->first();
    }

    public function getWithAudiences(): Collection
    {
        return $this->model
            ->with('audiences')
            ->get();
    }

    public function getWithAudiencesById(int $id): Greffier
    {
        return $this->model
            ->with('audiences')
            ->findOrFail($id);
    }

    public function activer(int $id): Greffier
    {
        $greffier = $this->find($id);

        $greffier->update([
            'actif' => true,
            'etat' => 1,
        ]);

        return $greffier;
    }

    public function desactiver(int $id): Greffier
    {
        $greffier = $this->find($id);

        $greffier->update([
            'actif' => false,
        ]);

        return $greffier;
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

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('nom', 'like', "%{$filters['search']}%")
                  ->orWhere('prenom', 'like', "%{$filters['search']}%")
                  ->orWhere('email', 'like', "%{$filters['search']}%");
            });
        }

        return $query->orderBy('nom')->paginate($perPage);
    }

    public function countActifs(): int
    {
        return $this->model->actif()->count();
    }

    public function getStatistiques(): array
    {
        return [
            'actifs' => $this->model->where('actif', true)->count(),
            'inactifs' => $this->model->where('actif', false)->count(),
            'valides' => $this->model->where('etat', 1)->count(),
        ];
    }
}
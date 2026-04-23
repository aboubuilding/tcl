<?php

namespace App\Repositories\Eloquent;

use App\Models\Juge;
use App\Repositories\Interfaces\JugeRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class JugeRepository implements JugeRepositoryInterface
{
    protected Juge $model;

    public function __construct(Juge $model)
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

    public function find(int $id): Juge
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Juge
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Juge
    {
        $juge = $this->find($id);
        $juge->update($data);
        return $juge;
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

    public function getActifsEtValides(): Collection
    {
        return $this->model->actif()->valide()->get();
    }

    public function findBySpecialite(string $specialite): Collection
    {
        return $this->model
            ->valide()
            ->where('specialite', $specialite)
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

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['actif'])) {
            $query->where('actif', $filters['actif']);
        }

        if (isset($filters['etat'])) {
            $query->where('etat', $filters['etat']);
        }

        if (!empty($filters['specialite'])) {
            $query->where('specialite', $filters['specialite']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('nom', 'like', "%{$filters['search']}%")
                  ->orWhere('prenom', 'like', "%{$filters['search']}%")
                  ->orWhere('email', 'like', "%{$filters['search']}%");
            });
        }

        return $query->paginate($perPage);
    }

    public function getWithAudiences(int $id): Juge
    {
        return $this->model->with('audiences')->findOrFail($id);
    }

    public function getWithJugements(int $id): Juge
    {
        return $this->model->with('jugements')->findOrFail($id);
    }

    public function getDisponiblesParDate(string $date): Collection
    {
        return $this->model
            ->actif()
            ->valide()
            ->whereDoesntHave('audiences', function ($query) use ($date) {
                $query->whereDate('date_audience', $date);
            })
            ->get();
    }

    public function countActifs(): int
    {
        return $this->model->actif()->count();
    }

    public function getStatistiquesJugements(): array
    {
        return $this->model
            ->withCount('jugements')
            ->get()
            ->map(function ($juge) {
                return [
                    'juge_id' => $juge->id,
                    'nom_complet' => $juge->nom_complet,
                    'nombre_jugements' => $juge->jugements_count,
                ];
            })
            ->toArray();
    }
}
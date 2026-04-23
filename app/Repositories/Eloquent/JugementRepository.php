<?php

namespace App\Repositories\Eloquent;

use App\Models\Jugement;
use App\Repositories\Interfaces\JugementRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class JugementRepository implements JugementRepositoryInterface
{
    protected Jugement $model;

    public function __construct(Jugement $model)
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

    public function find(int $id): Jugement
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Jugement
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Jugement
    {
        $jugement = $this->find($id);
        $jugement->update($data);
        return $jugement;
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

    public function getValides(): Collection
    {
        return $this->model->valide()->get();
    }

    public function getByAffaire(int $affaireId): Collection
    {
        return $this->model
            ->where('affaire_id', $affaireId)
            ->valide()
            ->orderByDesc('date_jugement')
            ->get();
    }

    public function getByJuge(int $jugeId): Collection
    {
        return $this->model
            ->where('juge_id', $jugeId)
            ->valide()
            ->orderByDesc('date_jugement')
            ->get();
    }

    public function getRecents(int $limit = 10): Collection
    {
        return $this->model
            ->valide()
            ->orderByDesc('date_jugement')
            ->limit($limit)
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model
            ->where(function ($query) use ($term) {
                $query->where('decision', 'like', "%{$term}%")
                      ->orWhere('resume', 'like', "%{$term}%");
            })
            ->get();
    }

    public function getWithRelations(): Collection
    {
        return $this->model
            ->with(['affaire', 'juge'])
            ->get();
    }

    public function getWithRelationsById(int $id): Jugement
    {
        return $this->model
            ->with(['affaire', 'juge'])
            ->findOrFail($id);
    }

    public function getBetweenDates(string $dateDebut, string $dateFin): Collection
    {
        return $this->model
            ->whereBetween('date_jugement', [$dateDebut, $dateFin])
            ->orderByDesc('date_jugement')
            ->get();
    }

    public function getWithPdf(): Collection
    {
        return $this->model
            ->whereNotNull('fichier_pdf')
            ->get();
    }

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['etat'])) {
            $query->where('etat', $filters['etat']);
        }

        if (!empty($filters['affaire_id'])) {
            $query->where('affaire_id', $filters['affaire_id']);
        }

        if (!empty($filters['juge_id'])) {
            $query->where('juge_id', $filters['juge_id']);
        }

        if (!empty($filters['date_debut']) && !empty($filters['date_fin'])) {
            $query->whereBetween('date_jugement', [
                $filters['date_debut'],
                $filters['date_fin']
            ]);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('decision', 'like', "%{$filters['search']}%")
                  ->orWhere('resume', 'like', "%{$filters['search']}%");
            });
        }

        return $query
            ->with(['affaire', 'juge'])
            ->orderByDesc('date_jugement')
            ->paginate($perPage);
    }

    public function count(): int
    {
        return $this->model->count();
    }

    public function countValides(): int
    {
        return $this->model->valide()->count();
    }

    public function getStatistiquesParJuge(): array
    {
        return $this->model
            ->selectRaw('juge_id, COUNT(*) as total')
            ->groupBy('juge_id')
            ->orderByDesc('total')
            ->get()
            ->toArray();
    }

    public function getStatistiquesParAffaire(): array
    {
        return $this->model
            ->selectRaw('affaire_id, COUNT(*) as total')
            ->groupBy('affaire_id')
            ->orderByDesc('total')
            ->get()
            ->toArray();
    }
}
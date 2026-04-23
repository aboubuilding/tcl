<?php

namespace App\Repositories\Eloquent;

use App\Models\Affaire;
use App\Repositories\Interfaces\AffaireRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AffaireRepository implements AffaireRepositoryInterface
{
    protected Affaire $model;

    public function __construct(Affaire $model)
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

    public function find(int $id): Affaire
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Affaire
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Affaire
    {
        $affaire = $this->find($id);
        $affaire->update($data);
        return $affaire;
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
        return $this->model->where('etat', 1)->get();
    }

    public function findByStatut(string $statut): Collection
    {
        return $this->model
            ->where('statut', $statut)
            ->where('etat', 1)
            ->get();
    }

    public function findByType(int $typeAffaireId): Collection
    {
        return $this->model
            ->where('type_affaires_id', $typeAffaireId)
            ->where('etat', 1)
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model
            ->where(function ($query) use ($term) {
                $query->where('num_dossier', 'like', "%{$term}%")
                      ->orWhere('demandeur', 'like', "%{$term}%")
                      ->orWhere('defendeur', 'like', "%{$term}%");
            })
            ->get();
    }

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['etat'])) {
            $query->where('etat', $filters['etat']);
        }

        if (!empty($filters['statut'])) {
            $query->where('statut', $filters['statut']);
        }

        if (!empty($filters['type_affaires_id'])) {
            $query->where('type_affaires_id', $filters['type_affaires_id']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('num_dossier', 'like', "%{$filters['search']}%")
                  ->orWhere('demandeur', 'like', "%{$filters['search']}%")
                  ->orWhere('defendeur', 'like', "%{$filters['search']}%");
            });
        }

        if (!empty($filters['date_debut']) && !empty($filters['date_fin'])) {
            $query->whereBetween('date_depot', [
                $filters['date_debut'],
                $filters['date_fin']
            ]);
        }

        return $query->with('typeAffaire')->paginate($perPage);
    }

    public function getFullDetails(int $id): Affaire
    {
        return $this->model
            ->with(['typeAffaire', 'audiences', 'pieces', 'jugements'])
            ->findOrFail($id);
    }

    public function getWithAudiences(int $id): Affaire
    {
        return $this->model->with('audiences')->findOrFail($id);
    }

    public function getWithPieces(int $id): Affaire
    {
        return $this->model->with('pieces')->findOrFail($id);
    }

    public function getWithJugements(int $id): Affaire
    {
        return $this->model->with('jugements')->findOrFail($id);
    }

    public function getByAudience(int $audienceId): Collection
    {
        return $this->model
            ->whereHas('audiences', function ($query) use ($audienceId) {
                $query->where('audience_id', $audienceId);
            })
            ->get();
    }

    public function attachToAudience(int $affaireId, int $audienceId): void
    {
        $affaire = $this->find($affaireId);
        $affaire->audiences()->attach($audienceId);
    }

    public function detachFromAudience(int $affaireId, int $audienceId): void
    {
        $affaire = $this->find($affaireId);
        $affaire->audiences()->detach($audienceId);
    }

    public function getBetweenDates(string $dateDebut, string $dateFin): Collection
    {
        return $this->model
            ->whereBetween('date_depot', [$dateDebut, $dateFin])
            ->get();
    }

    public function countByStatut(string $statut): int
    {
        return $this->model
            ->where('statut', $statut)
            ->count();
    }

    public function getStatistiquesParType(): array
    {
        return $this->model
            ->selectRaw('type_affaires_id, COUNT(*) as total')
            ->groupBy('type_affaires_id')
            ->get()
            ->toArray();
    }

    public function getStatistiquesParMois(): array
    {
        return $this->model
            ->selectRaw('YEAR(date_depot) as annee, MONTH(date_depot) as mois, COUNT(*) as total')
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get()
            ->toArray();
    }
}
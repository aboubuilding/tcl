<?php

namespace App\Repositories\Eloquent;

use App\Models\Audience;
use App\Repositories\Interfaces\AudienceRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Carbon\Carbon;

class AudienceRepository implements AudienceRepositoryInterface
{
    protected Audience $model;

    public function __construct(Audience $model)
    {
        $this->model = $model;
    }

    /*
    |--------------------------------------------------------------------------
    | CRUD de base
    |--------------------------------------------------------------------------
    */

    public function all(): Collection
    {
        return $this->model->all();
    }

    public function find(int $id): Audience
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Audience
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Audience
    {
        $audience = $this->find($id);
        $audience->update($data);
        return $audience;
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
    | Méthodes métier spécifiques
    |--------------------------------------------------------------------------
    */

    public function getActives(): Collection
    {
        return $this->model->actif()->get();
    }

    public function getAVenir(): Collection
    {
        return $this->model->aVenir()->get();
    }

    public function getPassees(): Collection
    {
        return $this->model->passe()->get();
    }

    public function getToday(): Collection
    {
        return $this->model->whereDate('date_audience', today())->get();
    }

    public function getByJuge(int $jugeId): Collection
    {
        return $this->model->where('juge_id', $jugeId)->get();
    }

    public function getByGreffier(int $greffierId): Collection
    {
        return $this->model->where('greffier_id', $greffierId)->get();
    }

    public function getBySalle(string $salle): Collection
    {
        return $this->model->where('salle', $salle)->get();
    }

    public function getBetweenDates(string $dateDebut, string $dateFin): Collection
    {
        return $this->model
            ->whereBetween('date_audience', [$dateDebut, $dateFin])
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model
            ->where('salle', 'like', "%{$term}%")
            ->orWhere('observation', 'like', "%{$term}%")
            ->get();
    }

    public function paginateWithFilters(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (isset($filters['etat'])) {
            $query->where('etat', $filters['etat']);
        }

        if (!empty($filters['juge_id'])) {
            $query->where('juge_id', $filters['juge_id']);
        }

        if (!empty($filters['greffier_id'])) {
            $query->where('greffier_id', $filters['greffier_id']);
        }

        if (!empty($filters['salle'])) {
            $query->where('salle', $filters['salle']);
        }

        if (!empty($filters['date_debut']) && !empty($filters['date_fin'])) {
            $query->whereBetween('date_audience', [$filters['date_debut'], $filters['date_fin']]);
        }

        return $query->orderBy('date_audience')->paginate($perPage);
    }

    /*
    |--------------------------------------------------------------------------
    | Gestion des relations avec les affaires
    |--------------------------------------------------------------------------
    */

    public function attachAffaire(int $audienceId, int $affaireId): void
    {
        $this->find($audienceId)->affaires()->attach($affaireId);
    }

    public function detachAffaire(int $audienceId, int $affaireId): void
    {
        $this->find($audienceId)->affaires()->detach($affaireId);
    }

    public function syncAffaires(int $audienceId, array $affaireIds): void
    {
        $this->find($audienceId)->affaires()->sync($affaireIds);
    }

    /*
    |--------------------------------------------------------------------------
    | Statistiques et compte
    |--------------------------------------------------------------------------
    */

    public function count(): int
    {
        return $this->model->count();
    }

    public function getStatistiquesParMois(): array
    {
        return $this->model
            ->selectRaw('YEAR(date_audience) as annee, MONTH(date_audience) as mois, COUNT(*) as total')
            ->groupBy('annee', 'mois')
            ->orderBy('annee')
            ->orderBy('mois')
            ->get()
            ->toArray();
    }
}
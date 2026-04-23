<?php

namespace App\Repositories\Eloquent;

use App\Models\AudienceAffaire;
use App\Repositories\Interfaces\AudienceAffaireRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AudienceAffaireRepository implements AudienceAffaireRepositoryInterface
{
    protected AudienceAffaire $model;

    public function __construct(AudienceAffaire $model)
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

    public function find(int $id): AudienceAffaire
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): AudienceAffaire
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): AudienceAffaire
    {
        $relation = $this->find($id);
        $relation->update($data);
        return $relation;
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

    public function getAffairesByAudience(int $audienceId): Collection
    {
        return $this->model
            ->with('affaire')
            ->where('audience_id', $audienceId)
            ->actif()
            ->get()
            ->pluck('affaire');
    }

    public function getAudiencesByAffaire(int $affaireId): Collection
    {
        return $this->model
            ->with('audience')
            ->where('affaire_id', $affaireId)
            ->actif()
            ->get()
            ->pluck('audience');
    }

    public function exists(int $affaireId, int $audienceId): bool
    {
        return $this->model
            ->where('affaire_id', $affaireId)
            ->where('audience_id', $audienceId)
            ->exists();
    }

    public function attach(int $affaireId, int $audienceId, int $etat = 1): AudienceAffaire
    {
        // Empêche les doublons
        if ($this->exists($affaireId, $audienceId)) {
            return $this->model
                ->where('affaire_id', $affaireId)
                ->where('audience_id', $audienceId)
                ->first();
        }

        return $this->model->create([
            'affaire_id' => $affaireId,
            'audience_id' => $audienceId,
            'etat' => $etat,
        ]);
    }

    public function detach(int $affaireId, int $audienceId): bool
    {
        return $this->model
            ->where('affaire_id', $affaireId)
            ->where('audience_id', $audienceId)
            ->delete();
    }

    public function updateEtat(int $affaireId, int $audienceId, int $etat): bool
    {
        return $this->model
            ->where('affaire_id', $affaireId)
            ->where('audience_id', $audienceId)
            ->update(['etat' => $etat]) > 0;
    }

    public function getByEtat(int $etat): Collection
    {
        return $this->model
            ->where('etat', $etat)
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

        if (!empty($filters['audience_id'])) {
            $query->where('audience_id', $filters['audience_id']);
        }

        return $query->with(['affaire', 'audience'])->paginate($perPage);
    }

    public function count(): int
    {
        return $this->model->count();
    }

    public function countAffairesByAudience(int $audienceId): int
    {
        return $this->model
            ->where('audience_id', $audienceId)
            ->actif()
            ->count();
    }
}
<?php

namespace App\Repositories\Eloquent;

use App\Models\Faq;
use App\Repositories\Interfaces\FaqRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FaqRepository implements FaqRepositoryInterface
{
    protected Faq $model;

    public function __construct(Faq $model)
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

    public function find(int $id): Faq
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Faq
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Faq
    {
        $faq = $this->find($id);
        $faq->update($data);
        return $faq;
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

    public function getValides(): Collection
    {
        return $this->model->valide()->get();
    }

    public function getActivesValides(): Collection
    {
        return $this->model
            ->actif()
            ->valide()
            ->get();
    }

    public function getInactives(): Collection
    {
        return $this->model
            ->where('actif', false)
            ->get();
    }

    public function search(string $term): Collection
    {
        return $this->model
            ->where(function ($query) use ($term) {
                $query->where('question', 'like', "%{$term}%")
                      ->orWhere('reponse', 'like', "%{$term}%");
            })
            ->get();
    }

    public function activer(int $id): Faq
    {
        $faq = $this->find($id);

        $faq->update([
            'actif' => true,
            'etat' => 1,
        ]);

        return $faq;
    }

    public function desactiver(int $id): Faq
    {
        $faq = $this->find($id);

        $faq->update([
            'actif' => false,
        ]);

        return $faq;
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
                $q->where('question', 'like', "%{$filters['search']}%")
                  ->orWhere('reponse', 'like', "%{$filters['search']}%");
            });
        }

        return $query->orderByDesc('id')->paginate($perPage);
    }

    public function countActives(): int
    {
        return $this->model->actif()->count();
    }

    public function getStatistiques(): array
    {
        return [
            'actives' => $this->model->where('actif', true)->count(),
            'inactives' => $this->model->where('actif', false)->count(),
            'valides' => $this->model->where('etat', 1)->count(),
        ];
    }
}
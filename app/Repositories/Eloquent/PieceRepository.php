<?php

namespace App\Repositories\Eloquents;

use App\Models\Piece;
use App\Repositories\Interfaces\PieceRepositoryInterface;
use Illuminate\Support\Collection;

class PieceRepository implements PieceRepositoryInterface
{
    protected Piece $model;

    /**
     * Injecte le modèle Piece
     */
    public function __construct(Piece $model)
    {
        $this->model = $model;
    }

    /**
     * Récupère toutes les pièces
     */
    public function all(): Collection
    {
        return $this->model->all();
    }

    /**
     * Récupère une pièce par ID
     */
    public function find(int $id): ?Piece
    {
        return $this->model->find($id);
    }

    /**
     * Crée une nouvelle pièce
     */
    public function create(array $data): Piece
    {
        return $this->model->create($data);
    }

    /**
     * Met à jour une pièce existante
     */
    public function update(int $id, array $data): bool
    {
        $piece = $this->find($id);
        if ($piece) {
            return $piece->update($data);
        }
        return false;
    }

    /**
     * Supprime une pièce
     */
    public function delete(int $id): bool
    {
        $piece = $this->find($id);
        if ($piece) {
            return $piece->delete();
        }
        return false;
    }

    /**
     * Récupère toutes les pièces valides (etat = 1)
     */
    public function getValides(): Collection
    {
        return $this->model->valide()->get();
    }

    /**
     * Récupère toutes les pièces d'une affaire spécifique
     */
    public function getByAffaire(int $affaireId): Collection
    {
        return $this->model->where('affaire_id', $affaireId)->get();
    }
}
<?php

namespace App\Repositories;

use App\Models\TypeAffaire;
use App\Repositories\Interfaces\TypeAffaireRepositoryInterface;

class TypeAffaireRepository implements TypeAffaireRepositoryInterface
{
    protected $model;

    public function __construct(TypeAffaire $model)
    {
        $this->model = $model;
    }

    /**
     * Récupère tous les enregistrements
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Récupère un enregistrement par ID
     */
    public function find(int $id)
    {
        return $this->model->find($id);
    }

    /**
     * Crée un enregistrement
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Met à jour un enregistrement
     */
    public function update(int $id, array $data)
    {
        $record = $this->find($id);
        if ($record) {
            $record->update($data);
        }
        return $record;
    }

    /**
     * Supprime un enregistrement
     */
    public function delete(int $id)
    {
        $record = $this->find($id);
        if ($record) {
            return $record->delete();
        }
        return false;
    }

    /**
     * Récupère tous les types d'affaires valides (etat = 1)
     */
    public function getValides()
    {
        return $this->model->valide()->get();
    }

    /**
     * Récupère un type d'affaire par son nom
     */
    public function getByNom(string $nom)
    {
        return $this->model->where('nom', $nom)->first();
    }
}
<?php

namespace App\Repositories\Eloquent;

use App\Models\Statistique;
use App\Repositories\Interfaces\StatistiqueRepositoryInterface;

class StatistiqueRepository implements StatistiqueRepositoryInterface
{
    protected $model;

    /**
     * Constructeur : injecte le modèle Statistique
     */
    public function __construct(Statistique $model)
    {
        $this->model = $model;
    }

    /**
     * Récupère tous les enregistrements
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Récupère un enregistrement par ID
     *
     * @param int $id
     * @return Statistique|null
     */
    public function find(int $id)
    {
        return $this->model->find($id);
    }

    /**
     * Crée un nouvel enregistrement
     *
     * @param array $data
     * @return Statistique
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Met à jour un enregistrement par ID
     *
     * @param int $id
     * @param array $data
     * @return bool
     */
    public function update(int $id, array $data)
    {
        $statistique = $this->find($id);
        if ($statistique) {
            return $statistique->update($data);
        }
        return false;
    }

    /**
     * Supprime un enregistrement par ID
     *
     * @param int $id
     * @return bool|null
     */
    public function delete(int $id)
    {
        $statistique = $this->find($id);
        if ($statistique) {
            return $statistique->delete();
        }
        return false;
    }

    /**
     * Récupère toutes les statistiques valides (etat = 1)
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getValides()
    {
        return $this->model->valide()->get();
    }

    /**
     * Récupère les statistiques par type
     *
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByType(string $type)
    {
        return $this->model->where('type', $type)->get();
    }

    /**
     * Récupère les statistiques d'une date spécifique
     *
     * @param string $dateStat
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getByDate(string $dateStat)
    {
        return $this->model->whereDate('date_stat', $dateStat)->get();
    }
}
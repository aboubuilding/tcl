<?php

namespace App\Repositories\Eloquents;

use App\Models\TexteJuridique;
use App\Repositories\Interfaces\TexteJuridiqueRepositoryInterface;

class TexteJuridiqueRepository implements TexteJuridiqueRepositoryInterface
{
    protected $model;

    /**
     * Constructeur injectant le modèle TexteJuridique
     */
    public function __construct(TexteJuridique $texteJuridique)
    {
        $this->model = $texteJuridique;
    }

    /**
     * Récupère tous les textes juridiques
     */
    public function all()
    {
        return $this->model->all();
    }

    /**
     * Récupère un texte juridique par ID
     */
    public function find(int $id)
    {
        return $this->model->find($id);
    }

    /**
     * Crée un nouveau texte juridique
     */
    public function create(array $data)
    {
        return $this->model->create($data);
    }

    /**
     * Met à jour un texte juridique par ID
     */
    public function update(int $id, array $data)
    {
        $texte = $this->find($id);
        if ($texte) {
            $texte->update($data);
            return $texte;
        }
        return null;
    }

    /**
     * Supprime un texte juridique par ID
     */
    public function delete(int $id)
    {
        $texte = $this->find($id);
        if ($texte) {
            return $texte->delete();
        }
        return false;
    }

    /**
     * Récupère les textes juridiques valides (etat = 1)
     */
    public function getValides()
    {
        return $this->model->valide()->get();
    }

    /**
     * Récupère les textes juridiques par type
     */
    public function getByType(string $type)
    {
        return $this->model->where('type', $type)->get();
    }

    /**
     * Récupère les textes juridiques publiés à une date spécifique
     */
    public function getByDate(string $date)
    {
        return $this->model->whereDate('date_publication', $date)->get();
    }
}
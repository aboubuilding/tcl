<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expert extends Model
{
    use HasFactory;

    protected $table = 'experts';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'nom',
        'prenom',
        'domaine_expertise',
        'telephone',
        'email',
        'actif',
        'etat',
    ];

    /**
     * Casts (conversion automatique des types)
     */
    protected $casts = [
        'actif' => 'boolean',
        'etat' => 'integer',
    ];

    /**
     * SCOPES
     */

    // Experts actifs (métier)
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // Enregistrements valides (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * ACCESSORS
     */

    // Nom complet
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }
}
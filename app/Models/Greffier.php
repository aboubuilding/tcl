<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Greffier extends Model
{
    use HasFactory;

    protected $table = 'greffiers';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'actif',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'actif' => 'boolean',
        'etat' => 'integer',
    ];

    /**
     * SCOPES
     */

    // Greffiers actifs
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // Greffiers valides (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * ACCESSORS
     */

    // Nom complet du greffier
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * RELATIONS
     */

    // Un greffier peut être lié à plusieurs audiences
    public function audiences()
    {
        return $this->hasMany(Audience::class);
    }
}
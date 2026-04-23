<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Juge extends Model
{
    use HasFactory;

    protected $table = 'juges';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'specialite',
        'date_nommination',
        'actif',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'actif' => 'boolean',
        'etat' => 'integer',
        'date_nommination' => 'date',
    ];

    /**
     * SCOPES
     */

    // Juges actifs
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // Juges valides (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * ACCESSORS
     */

    // Nom complet du juge
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    /**
     * RELATIONS
     */

    // Un juge peut être lié à plusieurs audiences
    public function audiences()
    {
        return $this->hasMany(Audience::class);
    }

    // Un juge peut rendre plusieurs jugements
    public function jugements()
    {
        return $this->hasMany(Jugement::class);
    }
}
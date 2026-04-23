<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Affaire extends Model
{
    use HasFactory;

    protected $table = 'affaires';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'num_dossier',
        'type_affaires_id',
        'demandeur',
        'defendeur',
        'date_depot',
        'statut',
        'etat',
    ];

    /**
     * Casts (types automatiques)
     */
    protected $casts = [
        'date_depot' => 'date',
        'etat' => 'integer',
    ];

    /**
     * RELATIONS
     */

    // Une affaire appartient à un type d'affaire
    public function typeAffaire()
    {
        return $this->belongsTo(TypeAffaire::class, 'type_affaires_id');
    }

    // Une affaire a plusieurs jugements
    public function jugements()
    {
        return $this->hasMany(Jugement::class);
    }

    // Une affaire a plusieurs pièces
    public function pieces()
    {
        return $this->hasMany(Piece::class);
    }

    // Relation many-to-many avec audiences via pivot audience_affaires
    public function audiences()
    {
        return $this->belongsToMany(
            Audience::class,
            'audience_affaires',
            'affaire_id',
            'audience_id'
        )->withTimestamps();
    }
}
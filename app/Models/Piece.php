<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Piece extends Model
{
    use HasFactory;

    protected $table = 'pieces';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'affaire_id',
        'nom_piece',
        'fichier_pdf',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'etat' => 'integer',
    ];

    /**
     * SCOPES
     */

    // Pièces valides (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * RELATIONS
     */

    // Une pièce appartient à une affaire
    public function affaire()
    {
        return $this->belongsTo(Affaire::class);
    }

    /**
     * ACCESSORS
     */

    // Nom du fichier complet avec chemin (optionnel)
    public function getFichierPathAttribute()
    {
        return asset('storage/' . $this->fichier_pdf);
    }
}
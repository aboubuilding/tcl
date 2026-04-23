<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TexteJuridique extends Model
{
    use HasFactory;

    protected $table = 'texte_juridiques';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'type',
        'numero',
        'titre',
        'description',
        'date_publication',
        'fichier_pdf',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'type' => 'string',
        'date_publication' => 'date',
        'etat' => 'integer',
    ];

    /**
     * SCOPES
     */

    // Texte juridique actif (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * ACCESSORS
     */

    // Retourne le chemin complet du fichier PDF
    public function getFichierPathAttribute()
    {
        return $this->fichier_pdf ? asset('storage/' . $this->fichier_pdf) : null;
    }
}
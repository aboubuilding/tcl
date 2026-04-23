<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    use HasFactory;

    protected $table = 'annonces';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'titre',
        'contenu',
        'publie',
        'date_publication',
        'etat',
    ];

    /**
     * Casts (conversion automatique des types)
     */
    protected $casts = [
        'publie' => 'boolean',
        'date_publication' => 'datetime',
        'etat' => 'integer',
    ];

    /**
     * SCOPES (optionnel mais recommandé)
     */

    // Annonces publiées
    public function scopePublie($query)
    {
        return $query->where('publie', true);
    }

    // Annonces actives
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * ACCESSOR (optionnel)
     */

    // Vérifie si l'annonce est effectivement publiée (avec date)
    public function getEstPublieAttribute()
    {
        return $this->publie && $this->date_publication !== null;
    }
}
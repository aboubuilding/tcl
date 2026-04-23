<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Statistique extends Model
{
    use HasFactory;

    protected $table = 'statistiques';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'type',
        'valeur',
        'date_stat',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'valeur' => 'integer',
        'date_stat' => 'date',
        'etat' => 'integer',
    ];

    /**
     * SCOPES
     */

    // Statistiques valides (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }
}
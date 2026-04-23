<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeAffaire extends Model
{
    use HasFactory;

    protected $table = 'type_affaires';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'nom',
        'description',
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

    // Types d'affaires actifs (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * RELATIONS
     */

    // Un type d'affaire peut avoir plusieurs affaires
    public function affaires()
    {
        return $this->hasMany(Affaire::class, 'type_affaires_id');
    }
}
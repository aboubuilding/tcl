<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audience extends Model
{
    use HasFactory;

    protected $table = 'audiences';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'date_audience',
        'heure',
        'salle',
        'juge_id',
        'greffier_id',
        'observation',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'date_audience' => 'date',
        'heure' => 'datetime:H:i:s',
        'etat' => 'integer',
    ];

    /**
     * RELATIONS
     */

    // Une audience appartient à un juge
    public function juge()
    {
        return $this->belongsTo(Juge::class);
    }

    // Une audience appartient à un greffier
    public function greffier()
    {
        return $this->belongsTo(Greffier::class);
    }

    // Relation many-to-many avec les affaires
    public function affaires()
    {
        return $this->belongsToMany(
            Affaire::class,
            'audience_affaires',
            'audience_id',
            'affaire_id'
        )->withTimestamps();
    }

    /**
     * SCOPES (optionnel mais utile)
     */

    // Audiences actives
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }

    // Audiences à venir
    public function scopeAVenir($query)
    {
        return $query->whereDate('date_audience', '>=', now());
    }

    // Audiences passées
    public function scopePasse($query)
    {
        return $query->whereDate('date_audience', '<', now());
    }

    /**
     * ACCESSOR
     */

    // Format complet date + heure
    public function getDateHeureAttribute()
    {
        return $this->date_audience->format('Y-m-d') . ' ' . $this->heure;
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jugement extends Model
{
    use HasFactory;

    protected $table = 'jugements';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'affaire_id',
        'juge_id',
        'date_jugement',
        'decision',
        'resume',
        'fichier_pdf',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'date_jugement' => 'date',
        'etat' => 'integer',
    ];

    /**
     * SCOPES
     */

    // Jugements valides (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * RELATIONS
     */

    // Relation vers l'affaire concernée
    public function affaire()
    {
        return $this->belongsTo(Affaire::class);
    }

    // Relation vers le juge qui a rendu le jugement
    public function juge()
    {
        return $this->belongsTo(Juge::class);
    }

    // Relation vers les audiences associées (optionnel)
    public function audiences()
    {
        return $this->hasMany(AudienceAffaire::class, 'affaire_id', 'affaire_id');
    }

    /**
     * ACCESSORS
     */

    // Résumé court de la décision
    public function getResumeCourtAttribute()
    {
        return \Str::limit($this->resume ?? $this->decision, 100);
    }
}
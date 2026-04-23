<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $table = 'faqs';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'question',
        'reponse',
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

    // FAQs actives (visibles)
    public function scopeActif($query)
    {
        return $query->where('actif', true);
    }

    // FAQs valides (etat = 1)
    public function scopeValide($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * ACCESSOR
     */

    // Résumé de la réponse (optionnel)
    public function getResumeAttribute()
    {
        return \Str::limit($this->reponse, 100);
    }
}
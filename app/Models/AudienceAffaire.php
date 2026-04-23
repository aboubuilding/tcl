<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AudienceAffaire extends Model
{
    use HasFactory;

    protected $table = 'audience_affaires';

    /**
     * Champs assignables
     */
    protected $fillable = [
        'affaire_id',
        'audience_id',
        'etat',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'etat' => 'integer',
    ];

    /**
     * RELATIONS
     */

    // Appartient à une affaire
    public function affaire()
    {
        return $this->belongsTo(Affaire::class);
    }

    // Appartient à une audience
    public function audience()
    {
        return $this->belongsTo(Audience::class);
    }

    /**
     * SCOPES
     */

    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }
}
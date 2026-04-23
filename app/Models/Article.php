<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory;

    protected $table = 'articles';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'titre',
        'slug',
        'contenu',
        'publie',
        'date_publication',
        'etat',
    ];

    /**
     * Casts (conversion automatique)
     */
    protected $casts = [
        'publie' => 'boolean',
        'date_publication' => 'datetime',
        'etat' => 'integer',
    ];

    /**
     * Boot : génération automatique du slug
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->titre) . '-' . uniqid();
            }
        });
    }

    /**
     * SCOPES
     */

    // Articles publiés
    public function scopePublie($query)
    {
        return $query->where('publie', true);
    }

    // Articles actifs
    public function scopeActif($query)
    {
        return $query->where('etat', 1);
    }

    /**
     * ACCESSOR
     */

    // Vérifie si l'article est réellement publié
    public function getEstPublieAttribute()
    {
        return $this->publie && $this->date_publication !== null;
    }
}
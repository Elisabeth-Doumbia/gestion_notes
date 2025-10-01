<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classe extends Model
{
    use HasFactory;

    // Colonnes autorisées pour le remplissage en masse
    protected $fillable = [
        'nom',
        'niveau',
        'code',
        'max_etudiants',
    ];

    /**
     * Une classe peut avoir plusieurs élèves
     */
    public function eleves()
    {
        return $this->hasMany(Eleve::class);
    }

    /**
     * Récupérer toutes les notes des élèves de cette classe
     * via la relation hasManyThrough
     */
    public function notes()
    {
        return $this->hasManyThrough(Note::class, Eleve::class);
    }

    /**
     * Récupérer le nombre d'élèves actuellement dans la classe
     * Cette méthode peut être appelée comme $classe->elevesCount()
     */
    public function elevesCount()
    {
        // Optionnel : utiliser avec eager loading pour éviter N+1 queries
        return $this->eleves()->count();
    }

    /**
     * Vérifier si la classe est pleine
     */
    public function isFull()
    {
        return $this->max_etudiants && $this->elevesCount() >= $this->max_etudiants;
    }
}







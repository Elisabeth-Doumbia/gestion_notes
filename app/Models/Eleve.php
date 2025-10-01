<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    use HasFactory;

    // Champs remplissables
    protected $fillable = [
        'matricule',
        'prenom',
        'nom',
        'email',
        'telephone',
        'numero_urgence',
        'classe_id'
        
    ];

    /**
     * Un élève appartient à une classe
     */
    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    /**
     * Un élève peut avoir plusieurs bulletins
     */
    public function bulletins()
    {
        return $this->hasMany(Bulletin::class);
    }

    /**
     * Un élève peut avoir plusieurs notes
     */
    public function notes()
    {
        return $this->hasMany(Note::class);
    }
}



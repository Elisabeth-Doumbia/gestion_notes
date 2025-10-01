<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enseignant extends Model
{
    use HasFactory;

    protected $table = 'enseignants';

    // Ajouter toutes les colonnes que tu veux pouvoir remplir avec create() ou update()
    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'email',
        'profession',
        'matricule',
    ];

    // Si tu veux, tu peux cacher le mot de passe
    protected $hidden = [
        'matricule',
    ];
}



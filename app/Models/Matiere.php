<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    protected $table = 'matieres';

    protected $fillable = [
        'code',
        'nom',
        'coefficient',
        'duree',  // obligatoire pour éviter l'erreur SQL
    ];
}


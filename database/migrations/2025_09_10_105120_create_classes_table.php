<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');                   // Nom de la classe, ex : Terminale D
            $table->string('niveau')->nullable();    // Niveau, ex : Lycée
            $table->string('code')->unique();        // Code unique de la classe
            $table->integer('max_etudiants')->default(30); // Nombre maximum d’étudiants
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};



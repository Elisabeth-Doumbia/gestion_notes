<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\EnseignantController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\BulletinController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Ici tu définis toutes les routes web de ton application
| Ces routes sont chargées par le RouteServiceProvider
| et contiennent le groupe de middleware "web".
|
*/

// Page d'accueil
Route::get('/', function () {
    return view('welcome'); // page d'accueil personnalisée
})->name('home');

// Redirection /dashboard vers accueil
Route::get('/dashboard', function () {
    return redirect()->route('home');
});

// -----------------------------
// Routes Élèves
// -----------------------------
Route::resource('eleves', EleveController::class)->parameters([
    'eleves' => 'eleve'
]);
Route::post('eleves/delete-multiple', [EleveController::class, 'deleteMultiple'])
    ->name('eleves.deleteMultiple');

// Possibilité d’ajouter une note directement depuis un élève
Route::post('/eleves/{eleve}/notes', [NoteController::class, 'store'])
    ->name('eleves.notes.store');

// -----------------------------
// Routes Classes
// -----------------------------
Route::resource('classes', ClasseController::class);
Route::post('classes/delete-multiple', [ClasseController::class, 'deleteMultiple'])
    ->name('classes.deleteMultiple');

// -----------------------------
// Routes Enseignants
// -----------------------------
Route::resource('enseignants', EnseignantController::class);
Route::post('enseignants/delete-multiple', [EnseignantController::class, 'deleteMultiple'])
    ->name('enseignants.deleteMultiple');

// -----------------------------
// Routes Matières
// -----------------------------
Route::resource('matieres', MatiereController::class);
Route::post('matieres/delete-multiple', [MatiereController::class, 'deleteMultiple'])
    ->name('matieres.deleteMultiple');

// -----------------------------
// Routes Notes
// -----------------------------
Route::resource('notes', NoteController::class);

// -----------------------------
// Routes Bulletins
// -----------------------------
Route::resource('bulletins', BulletinController::class);
Route::post('bulletins/generer/{bulletin}', [BulletinController::class, 'generer'])
    ->name('bulletins.generer');


// -------------------
// Auth routes désactivées (login, register, etc.)
// -------------------
// require __DIR__.'/auth.php';






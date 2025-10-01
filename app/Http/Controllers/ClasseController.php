<?php

namespace App\Http\Controllers;

use App\Models\Classe;
use Illuminate\Http\Request;

class ClasseController extends Controller
{
    /**
     * Afficher la liste des classes avec pagination
     */
    public function index()
    {
        $classes = Classe::orderBy('id', 'desc')->paginate(10);
        return view('classes.index', compact('classes'));
    }

    /**
     * Formulaire de création d'une classe
     */
    public function create()
    {
        return view('classes.create');
    }

    /**
     * Enregistrer une nouvelle classe
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'nullable|string|max:50',
            'code' => 'nullable|string|max:20',
            'max_etudiants' => 'nullable|integer|min:1',
        ]);

        Classe::create($request->all());

        return redirect()->route('classes.index')
                         ->with('success', 'Classe créée avec succès !');
    }

    /**
     * Formulaire pour modifier une classe
     */
    public function edit(Classe $classe)
    {
        return view('classes.edit', compact('classe'));
    }

    /**
     * Mettre à jour une classe
     */
    public function update(Request $request, Classe $classe)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'niveau' => 'nullable|string|max:50',
            'code' => 'nullable|string|max:20',
            'max_etudiants' => 'nullable|integer|min:1',
        ]);

        $classe->update($request->all());

        return redirect()->route('classes.index')
                         ->with('success', 'Classe mise à jour avec succès !');
    }

    /**
     * Supprimer une classe
     */
    public function destroy(Classe $classe)
    {
        $classe->delete();

        return redirect()->route('classes.index')
                         ->with('success', 'Classe supprimée avec succès !');
    }

    /**
     * Supprimer plusieurs classes
     */
    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids ?? [];
        if (!empty($ids)) {
            Classe::whereIn('id', $ids)->delete();
        }

        return response()->json(['success' => true]);
    }
}











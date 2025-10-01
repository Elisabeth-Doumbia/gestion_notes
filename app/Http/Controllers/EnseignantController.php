<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use Illuminate\Http\Request;

class EnseignantController extends Controller
{
    /**
     * Afficher la liste des enseignants.
     */
    public function index()
    {
        $enseignants = Enseignant::latest()->paginate(10);
        return view('enseignants.index', compact('enseignants'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        return view('enseignants.create');
    }

    /**
     * Enregistrer un nouvel enseignant.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:enseignants,matricule',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:enseignants,email',
            'profession' => 'required|string|max:255',
        ]);

        $enseignant = new Enseignant();
        $enseignant->matricule = $validated['matricule'];
        $enseignant->nom = $validated['nom'];
        $enseignant->prenom = $validated['prenom'];
        $enseignant->email = $validated['email'];
        $enseignant->profession = $validated['profession'];
        $enseignant->mot_de_passe = bcrypt($validated['matricule']); // 🔑 mot de passe = matricule
        $enseignant->save();

        return redirect()->route('enseignants.index')->with('success', 'Enseignant ajouté avec succès.');
    }

    /**
     * Afficher un enseignant spécifique.
     */
    public function show(Enseignant $enseignant)
    {
        return view('enseignants.show', compact('enseignant'));
    }

    /**
     * Afficher le formulaire d’édition.
     */
    public function edit(Enseignant $enseignant)
    {
        return view('enseignants.edit', compact('enseignant'));
    }

    /**
     * Mettre à jour un enseignant.
     */
    public function update(Request $request, Enseignant $enseignant)
    {
        $validated = $request->validate([
            'matricule' => 'required|unique:enseignants,matricule,' . $enseignant->id,
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:enseignants,email,' . $enseignant->id,
            'profession' => 'required|string|max:255',
        ]);

        $enseignant->matricule = $validated['matricule'];
        $enseignant->nom = $validated['nom'];
        $enseignant->prenom = $validated['prenom'];
        $enseignant->email = $validated['email'];
        $enseignant->profession = $validated['profession'];

        // Si tu veux aussi mettre à jour le mot de passe quand on change le matricule :
        $enseignant->mot_de_passe = bcrypt($validated['matricule']);

        $enseignant->save();

        return redirect()->route('enseignants.index')->with('success', 'Enseignant mis à jour avec succès.');
    }

    /**
     * Supprimer un enseignant.
     */
    public function destroy(Enseignant $enseignant)
    {
        $enseignant->delete();
        return redirect()->route('enseignants.index')->with('success', 'Enseignant supprimé avec succès.');
    }

    /**
     * Supprimer plusieurs enseignants à la fois.
     */
    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;
        Enseignant::whereIn('id', $ids)->delete();

        return redirect()->route('enseignants.index')->with('success', 'Enseignants supprimés avec succès.');
    }
}








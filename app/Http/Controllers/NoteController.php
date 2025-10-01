<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Eleve;
use App\Models\Matiere;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Afficher la liste des notes
     */
    public function index()
    {
        $notes = Note::with(['eleve', 'matiere'])->paginate(10);
        $eleves = Eleve::all();
        $matieres = Matiere::all();

        return view('notes.index', compact('notes', 'eleves', 'matieres'));
    }

    /**
     * Formulaire pour créer une nouvelle note
     */
    public function create()
    {
        $eleves = Eleve::all();
        $matieres = Matiere::all();

        return view('notes.create', compact('eleves', 'matieres'));
    }

    /**
     * Enregistrer une nouvelle note
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'eleve_id'       => 'required|exists:eleves,id',
            'matiere_id'     => 'required|exists:matieres,id',
            'note_devoir'    => 'nullable|numeric|min:0|max:20',
            'note_examen'    => 'nullable|numeric|min:0|max:20',
            'periode'        => 'required|string|max:191',
            'type_exam'      => 'nullable|string|max:191',
        ]);

        Note::create($validated);

        return redirect()->route('notes.index')
                         ->with('success', 'Note ajoutée avec succès.');
    }

    /**
     * Formulaire pour modifier une note
     */
    public function edit(Note $note)
    {
        $eleves = Eleve::all();
        $matieres = Matiere::all();

        return view('notes.edit', compact('note', 'eleves', 'matieres'));
    }

    /**
     * Mettre à jour une note
     */
    public function update(Request $request, Note $note)
    {
        $validated = $request->validate([
            'eleve_id'       => 'required|exists:eleves,id',
            'matiere_id'     => 'required|exists:matieres,id',
            'note_devoir'    => 'nullable|numeric|min:0|max:20',
            'note_examen'    => 'nullable|numeric|min:0|max:20',
            'periode'        => 'required|string|max:191',
            'type_exam'      => 'nullable|string|max:191',
        ]);

        $note->update($validated);

        return redirect()->route('notes.index')
                         ->with('success', 'Note mise à jour avec succès.');
    }

    /**
     * Supprimer une note
     */
    public function destroy(Note $note)
    {
        $note->delete();

        return redirect()->route('notes.index')
                         ->with('success', 'Note supprimée avec succès.');
    }
}




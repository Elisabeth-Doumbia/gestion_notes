<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Classe;
use App\Models\Matiere;
use App\Models\Note;
use Illuminate\Http\Request;

class EleveController extends Controller
{
    // Afficher tous les élèves avec pagination, recherche et chargement des matières
    public function index(Request $request)
    {
        $query = Eleve::with(['classe', 'notes.matiere']);

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nom', 'like', "%$search%")
                  ->orWhere('prenom', 'like', "%$search%")
                  ->orWhere('matricule', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%");
        }

        $eleves = $query->paginate(10);
        $classes = Classe::all();
        $matieres = Matiere::all();

        return view('eleves.index', compact('eleves', 'classes', 'matieres'));
    }

    // Formulaire pour ajouter un élève
    public function create()
    {
        $classes = Classe::all();
        $matieres = Matiere::all();
        return view('eleves.create', compact('classes', 'matieres'));
    }

    // Enregistrer un nouvel élève avec ses notes
    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|unique:eleves,matricule',
            'nom' => 'required',
            'prenom' => 'required',
            'classe_id' => 'required|exists:classes,id',
            'email' => 'nullable|email|unique:eleves,email',
            'telephone' => 'nullable',
            'numero_urgence' => 'nullable',
            'notes.*.matiere_id' => 'nullable|exists:matieres,id',
            'notes.*.note' => 'nullable|numeric|min:0|max:20',
            'notes.*.periode' => 'nullable|string',
            'notes.*.type_exam' => 'nullable|string',
        ]);

        $eleve = Eleve::create($request->only([
            'matricule', 'nom', 'prenom', 'classe_id', 'email', 'telephone', 'numero_urgence'
        ]));

        // Création des notes si fournies
        if ($request->has('notes')) {
            foreach ($request->notes as $noteData) {
                if (!empty($noteData['matiere_id']) && isset($noteData['note'])) {
                    Note::create([
                        'eleve_id'   => $eleve->id,
                        'matiere_id' => $noteData['matiere_id'],
                        'note'       => $noteData['note'],
                        'periode'    => $noteData['periode'] ?? '1er trimestre',
                        'type_exam'  => $noteData['type_exam'] ?? 'Devoir',
                    ]);
                }
            }
        }

        return redirect()->route('eleves.index')->with('success', 'Élève ajouté avec succès !');
    }

    // Formulaire pour modifier un élève
    public function edit(Eleve $eleve)
    {
        $classes = Classe::all();
        $matieres = Matiere::all();
        return view('eleves.edit', compact('eleve', 'classes', 'matieres'));
    }

    // Mettre à jour un élève et ses notes
    public function update(Request $request, Eleve $eleve)
    {
        $request->validate([
            'matricule' => 'required|unique:eleves,matricule,' . $eleve->id,
            'nom' => 'required',
            'prenom' => 'required',
            'classe_id' => 'required|exists:classes,id',
            'email' => 'nullable|email|unique:eleves,email,' . $eleve->id,
            'telephone' => 'nullable',
            'numero_urgence' => 'nullable',
            'notes.*.matiere_id' => 'nullable|exists:matieres,id',
            'notes.*.note' => 'nullable|numeric|min:0|max:20',
            'notes.*.periode' => 'nullable|string',
            'notes.*.type_exam' => 'nullable|string',
        ]);

        $eleve->update($request->only([
            'matricule', 'nom', 'prenom', 'classe_id', 'email', 'telephone', 'numero_urgence'
        ]));

        // Mise à jour ou création des notes
        if ($request->has('notes')) {
            foreach ($request->notes as $noteData) {
                if (!empty($noteData['matiere_id']) && isset($noteData['note'])) {
                    $eleve->notes()->updateOrCreate(
                        ['matiere_id' => $noteData['matiere_id']],
                        [
                            'note'      => $noteData['note'],
                            'periode'   => $noteData['periode'] ?? '1er trimestre',
                            'type_exam' => $noteData['type_exam'] ?? 'Devoir',
                        ]
                    );
                }
            }
        }

        return redirect()->route('eleves.index')->with('success', 'Élève mis à jour !');
    }

    // Supprimer un élève (et ses notes via cascade)
    public function destroy(Eleve $eleve)
    {
        $eleve->delete();
        return redirect()->route('eleves.index')->with('success', 'Élève supprimé !');
    }

    // Supprimer plusieurs élèves
    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;
        if (!empty($ids)) {
            Eleve::whereIn('id', $ids)->delete();
        }
        return response()->json(['success' => 'Élèves supprimés !']);
    }
}







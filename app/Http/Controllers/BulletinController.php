<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\Eleve;
use App\Models\Matiere;
use Illuminate\Http\Request;

class BulletinController extends Controller
{
    /**
     * Afficher la liste des bulletins avec filtres et pagination
     */
    public function index(Request $request)
    {
        $classes = Classe::all();

        $query = Bulletin::with(['eleve', 'classe']);

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('annee_scolaire')) {
            $query->where('annee_scolaire', $request->annee_scolaire);
        }

        $bulletins = $query->orderBy('id', 'desc')->paginate(10);

        return view('bulletins.index', compact('bulletins', 'classes'));
    }

    /**
     * Afficher le détail d’un bulletin
     */
    public function show(Bulletin $bulletin)
    {
        $bulletin->load(['eleve.notes.matiere', 'classe']); 

        return view('bulletins.show', compact('bulletin'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        $eleves = Eleve::all();
        $classes = Classe::all();
        $matieres = Matiere::all();
        $periodes = ['Trimestre 1', 'Trimestre 2', 'Trimestre 3']; 
        $annees = ['2022-2023', '2023-2024', '2024-2025'];

        return view('bulletins.form', compact('eleves', 'classes', 'matieres', 'periodes', 'annees'));
    }

    /**
     * Enregistrer un nouveau bulletin
     */
    public function store(Request $request)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire' => 'required|string|max:20',
            'periode' => 'required|string|max:50',
            'notes.*.devoir' => 'nullable|numeric|min:0|max:20',
            'notes.*.examen' => 'nullable|numeric|min:0|max:20',
        ]);

        $bulletin = Bulletin::create([
            'eleve_id' => $request->eleve_id,
            'classe_id' => $request->classe_id,
            'annee_scolaire' => $request->annee_scolaire,
            'periode' => $request->periode,
        ]);

        $this->saveNotesAndCalculerMoyenne($bulletin, $request->notes, $request->periode);

        return redirect()->route('bulletins.index')->with('success', 'Bulletin créé avec succès !');
    }

    /**
     * Formulaire pour modifier un bulletin
     */
    public function edit(Bulletin $bulletin)
    {
        $bulletin->load('eleve.notes');

        $eleves = Eleve::all();
        $classes = Classe::all();
        $matieres = Matiere::all();
        $periodes = ['Trimestre 1', 'Trimestre 2', 'Trimestre 3'];
        $annees = ['2022-2023', '2023-2024', '2024-2025'];

        return view('bulletins.form', compact('bulletin', 'eleves', 'classes', 'matieres', 'periodes', 'annees'));
    }

    /**
     * Mettre à jour un bulletin
     */
    public function update(Request $request, Bulletin $bulletin)
    {
        $request->validate([
            'eleve_id' => 'required|exists:eleves,id',
            'classe_id' => 'required|exists:classes,id',
            'annee_scolaire' => 'required|string|max:20',
            'periode' => 'required|string|max:50',
            'notes.*.devoir' => 'nullable|numeric|min:0|max:20',
            'notes.*.examen' => 'nullable|numeric|min:0|max:20',
        ]);

        $bulletin->update([
            'eleve_id' => $request->eleve_id,
            'classe_id' => $request->classe_id,
            'annee_scolaire' => $request->annee_scolaire,
            'periode' => $request->periode,
        ]);

        $this->saveNotesAndCalculerMoyenne($bulletin, $request->notes, $request->periode);

        return redirect()->route('bulletins.index')->with('success', 'Bulletin mis à jour !');
    }

    /**
     * Supprimer un bulletin
     */
    public function destroy(Bulletin $bulletin)
    {
        $bulletin->delete();
        return redirect()->route('bulletins.index')->with('success', 'Bulletin supprimé !');
    }

    /**
     * Générer le PDF du bulletin
     */
    public function generer(Bulletin $bulletin)
    {
        $bulletin->load('eleve', 'classe', 'eleve.notes.matiere');
        $pdf = \PDF::loadView('bulletins.pdf', compact('bulletin'));
        return $pdf->download("Bulletin_{$bulletin->eleve->nom}_{$bulletin->eleve->prenom}.pdf");
    }

    /**
     * Sauvegarde les notes, la période et calcule la moyenne + mention
     */
    private function saveNotesAndCalculerMoyenne(Bulletin $bulletin, $notes, $periode)
    {
        $total = 0;
        $count = 0;

        foreach ($notes as $matiereId => $noteData) {
            $devoir = $noteData['devoir'] ?? 0;
            $examen = $noteData['examen'] ?? 0;

            $bulletin->eleve->notes()->updateOrCreate(
                ['matiere_id' => $matiereId, 'periode' => $periode],
                ['note_devoir' => $devoir, 'note_examen' => $examen]
            );

            $total += ($devoir + $examen) / 2;
            $count++;
        }

        $bulletin->moyenne_generale = $count ? round($total / $count, 2) : null;

        if ($bulletin->moyenne_generale >= 16) $bulletin->mention = 'Très Bien';
        elseif ($bulletin->moyenne_generale >= 14) $bulletin->mention = 'Bien';
        elseif ($bulletin->moyenne_generale >= 12) $bulletin->mention = 'Assez Bien';
        elseif ($bulletin->moyenne_generale >= 10) $bulletin->mention = 'Passable';
        else $bulletin->mention = 'Insuffisant';

        $bulletin->save();
    }
}



<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    // ✅ Liste des matières avec recherche et pagination
    public function index(Request $request)
    {
        $search = $request->input('search');

        $matieres = Matiere::when($search, function ($query, $search) {
            return $query->where('nom', 'like', "%{$search}%")
                         ->orWhere('code', 'like', "%{$search}%")
                         ->orWhere('coefficient', 'like', "%{$search}%")
                         ->orWhere('duree', 'like', "%{$search}%");
        })->orderBy('id', 'desc')->paginate(10);

        return view('matieres.index', compact('matieres', 'search'));
    }

    // ✅ Formulaire d’ajout
    public function create()
    {
        return view('matieres.create');
    }

    // ✅ Enregistrement en base
    public function store(Request $request)
    {
        $request->validate([
            'code'        => 'required|string|max:10|unique:matieres,code',
            'nom'         => 'required|string|max:255',
            'coefficient' => 'required|numeric|min:1',
            'duree'       => 'required|integer|min:1',
        ]);

        Matiere::create([
            'code'        => $request->code,
            'nom'         => $request->nom,
            'coefficient' => $request->coefficient,
            'duree'       => $request->duree,
        ]);

        return redirect()->route('matieres.index')
                         ->with('success', 'Matière ajoutée avec succès');
    }

    // ✅ Formulaire d’édition
    public function edit($id)
    {
        $matiere = Matiere::findOrFail($id);
        return view('matieres.edit', compact('matiere'));
    }

    // ✅ Mise à jour
    public function update(Request $request, $id)
    {
        $matiere = Matiere::findOrFail($id);

        $request->validate([
            'code'        => 'required|string|max:10|unique:matieres,code,' . $matiere->id,
            'nom'         => 'required|string|max:255',
            'coefficient' => 'required|numeric|min:1',
            'duree'       => 'required|integer|min:1',
        ]);

        $matiere->update([
            'code'        => $request->code,
            'nom'         => $request->nom,
            'coefficient' => $request->coefficient,
            'duree'       => $request->duree,
        ]);

        return redirect()->route('matieres.index')
                         ->with('success', 'Matière mise à jour avec succès');
    }

    // ✅ Suppression
    public function destroy($id)
    {
        $matiere = Matiere::findOrFail($id);
        $matiere->delete();

        return redirect()->route('matieres.index')
                         ->with('success', 'Matière supprimée avec succès');
    }

    // ✅ Suppression multiple via fetch/AJAX
    public function deleteMultiple(Request $request)
    {
        $ids = $request->ids;
        if (!empty($ids)) {
            Matiere::whereIn('id', $ids)->delete();
        }
        return response()->json(['success' => true]);
    }
}



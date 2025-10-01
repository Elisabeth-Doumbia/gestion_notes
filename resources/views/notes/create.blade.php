@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Ajouter une note</h2>

    <form action="{{ route('notes.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Élève</label>
            <select name="eleve_id" class="form-control" required>
                <option value="">-- Sélectionner --</option>
                @foreach($eleves as $eleve)
                    <option value="{{ $eleve->id }}">{{ $eleve->prenom }} {{ $eleve->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Matière</label>
            <select name="matiere_id" class="form-control" required>
                <option value="">-- Sélectionner --</option>
                @foreach($matieres as $matiere)
                    <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Note devoir</label>
            <input type="number" step="0.01" name="note_devoir" class="form-control">
        </div>

        <div class="mb-3">
            <label>Note examen</label>
            <input type="number" step="0.01" name="note_examen" class="form-control">
        </div>

        <div class="mb-3">
            <label>Période</label>
            <input type="text" name="periode" class="form-control" value="Trimestre 1" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection

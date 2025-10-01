{{-- resources/views/notes/edit.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Note</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Modifier la note</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('notes.update', $note->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            {{-- Élève --}}
            <div class="col-md-6">
                <label for="eleve_id" class="form-label">Élève</label>
                <select name="eleve_id" id="eleve_id" class="form-control" required>
                    <option value="">-- Sélectionner un élève --</option>
                    @foreach($eleves as $eleveItem)
                        <option value="{{ $eleveItem->id }}" {{ $note->eleve_id == $eleveItem->id ? 'selected' : '' }}>
                            {{ $eleveItem->prenom }} {{ $eleveItem->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Matière --}}
            <div class="col-md-6">
                <label for="matiere_id" class="form-label">Matière</label>
                <select name="matiere_id" id="matiere_id" class="form-control" required>
                    <option value="">-- Sélectionner une matière --</option>
                    @foreach($matieres as $matiereItem)
                        <option value="{{ $matiereItem->id }}" {{ $note->matiere_id == $matiereItem->id ? 'selected' : '' }}>
                            {{ $matiereItem->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Note devoir --}}
            <div class="col-md-6">
                <label for="note_devoir" class="form-label">Note Devoir</label>
                <input type="number" step="0.01" min="0" max="20" name="note_devoir" id="note_devoir" class="form-control" value="{{ old('note_devoir', $note->note_devoir) }}" required>
            </div>

            {{-- Note examen --}}
            <div class="col-md-6">
                <label for="note_examen" class="form-label">Note Examen</label>
                <input type="number" step="0.01" min="0" max="20" name="note_examen" id="note_examen" class="form-control" value="{{ old('note_examen', $note->note_examen) }}" required>
            </div>

            {{-- Période --}}
            <div class="col-md-6">
                <label for="periode" class="form-label">Période</label>
                <input type="text" name="periode" id="periode" class="form-control" value="{{ old('periode', $note->periode) }}" required>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('notes.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

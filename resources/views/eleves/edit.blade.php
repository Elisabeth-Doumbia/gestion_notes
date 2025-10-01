{{-- resources/views/eleves/edit.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Élève</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Modifier l'élève : {{ $eleve->prenom }} {{ $eleve->nom }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('eleves.update', $eleve->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="text" name="matricule" id="matricule" class="form-control" value="{{ old('matricule', $eleve->matricule) }}" required>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom', $eleve->prenom) }}" required>
            </div>
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom', $eleve->nom) }}" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $eleve->email) }}">
            </div>
            <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="form-control" value="{{ old('telephone', $eleve->telephone) }}">
            </div>
            <div class="col-md-6">
                <label for="numero_urgence" class="form-label">Numéro d’urgence</label>
                <input type="text" name="numero_urgence" id="numero_urgence" class="form-control" value="{{ old('numero_urgence', $eleve->numero_urgence) }}">
            </div>
            <div class="col-md-6">
                <label for="classe_id" class="form-label">Classe</label>
                <select name="classe_id" id="classe_id" class="form-control" required>
                    <option value="">-- Sélectionner une classe --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ $eleve->classe_id == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <hr>

        <h5>Notes</h5>
        <div id="notesContainer">
            @foreach($eleve->notes as $index => $note)
            <div class="row g-3 mb-2 note-row">
                <div class="col-md-6">
                    <label class="form-label">Matière</label>
                    <select name="notes[{{ $index }}][matiere_id]" class="form-control">
                        <option value="">-- Sélectionner --</option>
                        @foreach($matieres as $matiere)
                            <option value="{{ $matiere->id }}" {{ $note->matiere_id == $matiere->id ? 'selected' : '' }}>
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Note</label>
                    <input type="number" step="0.01" name="notes[{{ $index }}][valeur]" class="form-control" value="{{ old("notes.$index.valeur", $note->valeur) }}">
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('eleves.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

{{-- resources/views/bulletins/edit.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Bulletin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Modifier le bulletin de : {{ $bulletin->eleve->prenom }} {{ $bulletin->eleve->nom }}</h2>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('bulletins.update', $bulletin->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            {{-- Élève --}}
            <div class="col-md-6">
                <label class="form-label">Élève</label>
                <input type="text" class="form-control" value="{{ $bulletin->eleve->nom }} {{ $bulletin->eleve->prenom }}" disabled>
            </div>

            {{-- Classe --}}
            <div class="col-md-6">
                <label for="classe_id" class="form-label">Classe</label>
                <select name="classe_id" id="classe_id" class="form-control" required>
                    <option value="">-- Sélectionner une classe --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ $bulletin->classe_id == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Année scolaire --}}
            <div class="col-md-6">
                <label for="annee_scolaire" class="form-label">Année scolaire</label>
                <select name="annee_scolaire" id="annee_scolaire" class="form-control" required>
                    <option value="">-- Sélectionner l'année --</option>
                    @foreach($annees as $annee)
                        <option value="{{ $annee }}" {{ $bulletin->annee_scolaire == $annee ? 'selected' : '' }}>
                            {{ $annee }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Moyenne générale --}}
            <div class="col-md-6">
                <label for="moyenne_generale" class="form-label">Moyenne générale</label>
                <input type="number" step="0.01" min="0" max="20" 
                       name="moyenne_generale" id="moyenne_generale"
                       class="form-control"
                       value="{{ old('moyenne_generale', $bulletin->moyenne_generale) }}">
            </div>

            {{-- Mention --}}
            <div class="col-md-6">
                <label for="mention" class="form-label">Mention</label>
                <input type="text" name="mention" id="mention" 
                       class="form-control" placeholder="Ex: Passable, Bien, Très Bien..."
                       value="{{ old('mention', $bulletin->mention) }}">
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
            <a href="{{ route('bulletins.index') }}" class="btn btn-secondary">⬅️ Annuler</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

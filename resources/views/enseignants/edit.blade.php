{{-- resources/views/enseignants/edit.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Enseignant</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h2 class="mb-4">Modifier l’enseignant : {{ $enseignant->prenom }} {{ $enseignant->nom }}</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('enseignants.update', $enseignant->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" 
                       value="{{ old('nom', $enseignant->nom) }}" required>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" 
                       value="{{ old('prenom', $enseignant->prenom) }}" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" 
                       value="{{ old('email', $enseignant->email) }}">
            </div>
            <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="text" name="telephone" id="telephone" class="form-control" 
                       value="{{ old('telephone', $enseignant->telephone) }}">
            </div>
            <div class="col-md-6">
                <label for="profession" class="form-label">Profession</label>
                <input type="text" name="profession" id="profession" class="form-control" 
                       value="{{ old('profession', $enseignant->profession) }}">
            </div>
            <div class="col-md-6">
                <label for="matricule" class="form-label">Matricule</label>
                <input type="password" name="matricule" id="matricule" class="form-control">
                <small class="text-muted">Laisser vide pour ne pas changer le matricule</small>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="{{ route('enseignants.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


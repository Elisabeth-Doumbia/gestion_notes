{{-- resources/views/bulletins/form.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ isset($bulletin) ? 'Modifier Bulletin' : 'Créer Bulletin' }}</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }

.topbar {
    display: flex; justify-content: flex-end; align-items: center;
    padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    position: sticky; top: 0; z-index: 1000; transition: background-color 0.3s;
}
.topbar .icon { font-size: 1.3rem; margin-left: 20px; cursor: pointer; color: #333; transition: color 0.3s; }
.topbar .icon:hover { color: #4caf50; }

.header { padding: 40px 20px; text-align: center; font-weight: bold; font-size: 2rem; color: #333; }

.card { border-radius: 0.75rem; box-shadow: 0 2px 6px rgba(0,0,0,0.1); margin-bottom: 15px; }
.card-body input, .card-body select { border-radius: 0.5rem; }

label.fw-bold { color: #495057; }

body.dark-mode { background-color: #121212; color: #f5f5f5; }
body.dark-mode .topbar { background-color: #1f1f1f; }
body.dark-mode .header { color: #f5f5f5; }
body.dark-mode .card { background-color: #1f1f1f; color: #f5f5f5; }
</style>
</head>
<body>

{{-- Topbar --}}
<div class="topbar">
    <i class="bi bi-moon-fill icon" id="toggleTheme" title="Mode sombre"></i>
    <i class="bi bi-person-circle icon" title="Profil"></i>
</div>

<div class="container mt-4">
    <div class="header">{{ isset($bulletin) ? 'Modifier Bulletin' : 'Créer Bulletin' }}</div>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ isset($bulletin) ? route('bulletins.update', $bulletin->id) : route('bulletins.store') }}" method="POST">
        @csrf
        @if(isset($bulletin)) @method('PUT') @endif

        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label fw-bold">Élève</label>
                <select name="eleve_id" class="form-select" required>
                    <option value="">-- Sélectionner un élève --</option>
                    @foreach($eleves as $eleve)
                        <option value="{{ $eleve->id }}" {{ old('eleve_id', $bulletin->eleve_id ?? '') == $eleve->id ? 'selected' : '' }}>
                            {{ $eleve->prenom }} {{ $eleve->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Classe</label>
                <select name="classe_id" class="form-select" required>
                    <option value="">-- Sélectionner une classe --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}" {{ old('classe_id', $bulletin->classe_id ?? '') == $classe->id ? 'selected' : '' }}>
                            {{ $classe->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Année scolaire</label>
                <input type="text" name="annee_scolaire" class="form-control" placeholder="2024-2025"
                    value="{{ old('annee_scolaire', $bulletin->annee_scolaire ?? '') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold">Période</label>
                <select name="periode" class="form-select" required>
                    <option value="">-- Sélectionner une période --</option>
                    @foreach($periodes as $p)
                        <option value="{{ $p }}" {{ old('periode', $bulletin->periode ?? '') == $p ? 'selected' : '' }}>
                            {{ $p }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <hr class="my-4">
        <h5 class="mb-3 text-primary">Notes des matières</h5>
        <div id="notesContainer">
            @foreach($matieres as $matiere)
                <div class="card">
                    <div class="card-body row align-items-center g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-bold">{{ $matiere->nom }}</label>
                        </div>
                        <div class="col-md-4">
                            <input type="number" step="0.01" min="0" max="20"
                                name="notes[{{ $matiere->id }}][devoir]"
                                class="form-control"
                                placeholder="Devoir"
                                value="{{ old("notes.$matiere->id.devoir", isset($bulletin) ? ($bulletin->eleve->notes->where('matiere_id', $matiere->id)->first()->note_devoir ?? '') : '') }}">
                        </div>
                        <div class="col-md-4">
                            <input type="number" step="0.01" min="0" max="20"
                                name="notes[{{ $matiere->id }}][examen]"
                                class="form-control"
                                placeholder="Examen"
                                value="{{ old("notes.$matiere->id.examen", isset($bulletin) ? ($bulletin->eleve->notes->where('matiere_id', $matiere->id)->first()->note_examen ?? '') : '') }}">
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 mb-5">
            <button type="submit" class="btn btn-success px-4">{{ isset($bulletin) ? 'Mettre à jour' : 'Enregistrer' }}</button>
            <a href="{{ route('bulletins.index') }}" class="btn btn-secondary px-4 ms-2">Annuler</a>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleTheme = document.getElementById('toggleTheme');
toggleTheme.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    toggleTheme.classList.toggle('bi-moon-fill');
    toggleTheme.classList.toggle('bi-sun-fill');
});
</script>
</body>
</html>

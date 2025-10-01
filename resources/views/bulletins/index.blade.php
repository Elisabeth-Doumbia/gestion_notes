<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Bulletins</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }
.topbar { display: flex; justify-content: flex-end; align-items: center; padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
.topbar .icon { font-size: 1.3rem; margin-left: 20px; cursor: pointer; color: #333; }
.topbar .icon:hover { color: #4caf50; }
.header { padding: 40px 20px; text-align: center; font-weight: bold; font-size: 2rem; color: #333; }
.table-section { margin-top: 50px; }
.table-responsive { box-shadow: 0 2px 6px rgba(0,0,0,0.1); border-radius: 10px; padding: 10px; background-color: white; }
footer { text-align: center; padding: 15px; background-color: #f1f1f1; margin-top: 50px; }
body.dark-mode { background-color: #121212; color: #f5f5f5; }
body.dark-mode .topbar { background-color: #1f1f1f; }
body.dark-mode .table-responsive { background-color: #1f1f1f; color: #f5f5f5; }
</style>
</head>
<body>

<div class="topbar">
    <a href="{{ route('home') }}" class="btn btn-secondary me-3">← Accueil</a>
    <i class="bi bi-moon-fill icon" id="toggleTheme" title="Mode sombre"></i>
</div>

<div class="header">Gestion des Bulletins</div>

<div class="container my-4">
    <form class="row g-3" method="GET" action="{{ route('bulletins.index') }}">
        <div class="col-md-4">
            <label>Classe</label>
            <select name="classe_id" class="form-select">
                <option value="">-- Toutes les classes --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ request('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label>Année scolaire</label>
            <input type="text" name="annee_scolaire" class="form-control" placeholder="2024-2025" value="{{ request('annee_scolaire') }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary me-2">Filtrer</button>
            <a href="{{ route('bulletins.index') }}" class="btn btn-secondary">Réinitialiser</a>
        </div>
    </form>
</div>

<div class="container table-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Liste des Bulletins</h3>
        <a href="{{ route('bulletins.create') }}" class="btn btn-success">+ Nouveau Bulletin</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Élève</th>
                    <th>Classe</th>
                    <th>Année</th>
                    <th>Moyenne</th>
                    <th>Mention</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bulletins as $bulletin)
                <tr>
                    <td>{{ $bulletin->id }}</td>
                    <td>{{ $bulletin->eleve->prenom }} {{ $bulletin->eleve->nom }}</td>
                    <td>{{ $bulletin->classe->nom }}</td>
                    <td>{{ $bulletin->annee_scolaire }}</td>
                    <td><span class="badge bg-info">{{ $bulletin->moyenne_generale ?? '-' }}</span></td>
                    <td><span class="badge bg-success">{{ $bulletin->mention ?? '-' }}</span></td>
                    <td class="d-flex justify-content-center gap-2">
                        <a href="{{ route('bulletins.show', $bulletin->id) }}" class="btn btn-sm btn-primary">Voir</a>
                        <a href="{{ route('bulletins.edit', $bulletin->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('bulletins.destroy', $bulletin->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                        <form action="{{ route('bulletins.generer', $bulletin->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success">PDF</button>
                        </form>
                        <button onclick="window.print()" class="btn btn-sm btn-info">🖨 Imprimer</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">⚠ Aucun bulletin trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Showing {{ $bulletins->firstItem() ?? 0 }} to {{ $bulletins->lastItem() ?? 0 }} of {{ $bulletins->total() ?? 0 }} bulletins
        </div>
        <div>
            {{ $bulletins->withQueryString()->links() }}
        </div>
    </div>
</div>

<footer>by Liza</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleTheme = document.getElementById('toggleTheme');
toggleTheme.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    toggleTheme.classList.toggle('bi-sun-fill');
    toggleTheme.classList.toggle('bi-moon-fill');
});
</script>
</body>
</html>

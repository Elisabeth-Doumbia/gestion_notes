{{-- resources/views/classes/index.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des classes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }

.topbar {
    display: flex; justify-content: flex-start; align-items: center;
    padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    position: sticky; top: 0; z-index: 1000;
}
.topbar .icon { font-size: 1.3rem; margin-left: 20px; cursor: pointer; color: #333; }
.topbar .icon:hover { color: #4caf50; }

.header { padding: 40px 20px; text-align: center; font-weight: bold; font-size: 2rem; color: #333; }

.cards-container { display: flex; justify-content: flex-end; padding: 20px; }
.card-custom { background-color: white; color: #333; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); padding: 15px 20px; text-align: center; cursor: pointer; min-width: 200px; transition: all 0.3s ease; }
.card-custom:hover { background-color: #4caf50; color: white; transform: translateY(-3px); }
a.card-custom { text-decoration: none; }

.table-section { margin-top: 50px; }
.table-responsive { box-shadow: 0 2px 6px rgba(0,0,0,0.1); border-radius: 10px; padding: 10px; background-color: white; }

footer { text-align: center; padding: 15px; background-color: #f1f1f1; margin-top: 50px; }

body.dark-mode { background-color: #121212; color: #f5f5f5; }
body.dark-mode .topbar { background-color: #1f1f1f; }
body.dark-mode .card-custom { background-color: #1f1f1f; color: #f5f5f5; }
body.dark-mode .card-custom:hover { background-color: #4caf50; color: white; }
body.dark-mode .header { color: #f5f5f5; }
body.dark-mode .table-responsive { background-color: #1f1f1f; color: #f5f5f5; }
</style>
</head>
<body>

{{-- Topbar --}}
<div class="topbar">
    <a href="{{ route('home') }}" class="btn btn-secondary me-3">← Accueil</a>
    <i class="bi bi-moon-fill icon" id="toggleTheme" title="Mode sombre"></i>
    <i class="bi bi-calendar-fill icon" title="Calendrier"></i>
    <i class="bi bi-bell-fill icon" title="Notifications"></i>
    <i class="bi bi-person-circle icon" title="Profil"></i>
</div>

{{-- Header --}}
<div class="header">
    Gestion des classes
</div>

{{-- Carte unique --}}
<div class="cards-container">
    <a href="#classes" class="card-custom"><h5>Gestion des classes</h5></a>
</div>

{{-- Section Gestion des classes --}}
<div class="container table-section" id="classes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Liste des classes</h3>
        <div class="d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addClasseModal">+ New</button>
            <button class="btn btn-danger" id="deleteSelected">Delete</button>
        </div>
    </div>

    {{-- Recherche --}}
    <form class="d-flex justify-content-end mb-3" action="{{ route('classes.index') }}" method="GET">
        <input type="text" name="search" class="form-control w-25 me-2" placeholder="Rechercher..." value="{{ request('search') }}">
        <button class="btn btn-secondary">Go</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Niveau</th>
                    <th>Nombre max étudiants</th>
                    <th>Nombre actuel étudiants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($classes as $classe)
                <tr>
                    <td><input type="checkbox" class="selectItem" value="{{ $classe->id }}"></td>
                    <td>{{ $classe->code }}</td>
                    <td>{{ $classe->nom }}</td>
                    <td>{{ $classe->niveau }}</td>
                    <td>{{ $classe->max_etudiants }}</td>
                    <td>{{ $classe->current_etudiants }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('classes.edit', $classe->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('classes.destroy', $classe->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Aucune classe disponible.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Showing {{ $classes->firstItem() ?? 0 }} to {{ $classes->lastItem() ?? 0 }} of {{ $classes->total() ?? 0 }} classes
        </div>
        <div>
            {{ $classes->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- Modal Ajouter une classe --}}
<div class="modal fade" id="addClasseModal" tabindex="-1" aria-labelledby="addClasseModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('classes.store') }}">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addClasseModalLabel">Ajouter une classe</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label for="code" class="form-label">Code</label>
                  <input type="text" class="form-control" id="code" name="code" required>
              </div>
              <div class="mb-3">
                  <label for="nom" class="form-label">Nom</label>
                  <input type="text" class="form-control" id="nom" name="nom" required>
              </div>
              <div class="mb-3">
                  <label for="niveau" class="form-label">Niveau</label>
                  <input type="text" class="form-control" id="niveau" name="niveau" required>
              </div>
              <div class="mb-3">
                  <label for="max_etudiants" class="form-label">Nombre max d'étudiants</label>
                  <input type="number" class="form-control" id="max_etudiants" name="max_etudiants" required>
              </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="submit" class="btn btn-success">Ajouter</button>
          </div>
        </div>
    </form>
  </div>
</div>

<footer>by Liza</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleTheme = document.getElementById('toggleTheme');
toggleTheme.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    toggleTheme.classList.toggle('bi-moon-fill');
    toggleTheme.classList.toggle('bi-sun-fill');
});

// Select All
document.getElementById('selectAll').addEventListener('click', function() {
    document.querySelectorAll('.selectItem').forEach(cb => cb.checked = this.checked);
});

// Delete multiple
document.getElementById('deleteSelected').addEventListener('click', function(){
    const ids = Array.from(document.querySelectorAll('.selectItem:checked')).map(cb => cb.value);
    if(ids.length > 0){
        if(confirm('Supprimer les classes sélectionnées ?')){
            fetch('{{ route("classes.deleteMultiple") }}', {
                method: 'POST',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                body: JSON.stringify({ids: ids})
            }).then(res => location.reload());
        }
    } else alert('Sélectionnez au moins une classe');
});
</script>
</body>
</html>

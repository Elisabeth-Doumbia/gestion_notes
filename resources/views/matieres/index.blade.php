<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Matières</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }
.topbar { display: flex; justify-content: flex-end; align-items: center; padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
.topbar .icon { font-size: 1.3rem; margin-left: 20px; cursor: pointer; color: #333; transition: color 0.3s; }
.topbar .icon:hover { color: #4caf50; }
.header { padding: 40px 20px; text-align: center; font-weight: bold; font-size: 2rem; color: #333; }
.cards-container { display: flex; justify-content: flex-end; padding: 20px; }
.card-custom { background-color: white; color: #333; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); padding: 15px 20px; text-align: center; transition: all 0.3s ease; cursor: pointer; min-width: 200px; }
.card-custom:hover { background-color: #4caf50; color: white; transform: translateY(-3px); }
.card-custom h5 { margin: 0; font-size: 1rem; }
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
    Gestion des Matières
</div>

{{-- Carte unique pour Gestion des matières --}}
<div class="cards-container">
    <a href="#matieres" class="card-custom"><h5>Gestion des matières</h5></a>
</div>

{{-- Section Gestion des matières --}}
<div class="container table-section" id="matieres">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('home') }}" class="btn btn-secondary">← Accueil</a>
        <h3>Liste des matières</h3>
        <div class="d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addMatiereModal">+ New</button>
            <button class="btn btn-danger" id="deleteSelected">Delete</button>
        </div>
    </div>

    {{-- Recherche --}}
    <form class="d-flex justify-content-end mb-3" action="{{ route('matieres.index') }}" method="GET">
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
                    <th>Coefficient</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($matieres as $matiere)
                <tr>
                    <td><input type="checkbox" class="selectItem" value="{{ $matiere->id }}"></td>
                    <td>{{ $matiere->code }}</td>
                    <td>{{ $matiere->nom }}</td>
                    <td>{{ $matiere->coefficient }}</td>
                    <td>{{ $matiere->duree }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('matieres.edit', $matiere->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('matieres.destroy', $matiere->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Showing {{ $matieres->firstItem() ?? 0 }} to {{ $matieres->lastItem() ?? 0 }} of {{ $matieres->total() ?? 0 }} matières
        </div>
        <div>
            {{ $matieres->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- Modal Ajouter une matière --}}
<div class="modal fade" id="addMatiereModal" tabindex="-1" aria-labelledby="addMatiereModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('matieres.store') }}">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addMatiereModalLabel">Ajouter une matière</h5>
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
                  <label for="coefficient" class="form-label">Coefficient</label>
                  <input type="number" class="form-control" id="coefficient" name="coefficient" required min="1">
              </div>
              <div class="mb-3">
                  <label for="duree" class="form-label">Durée (heures)</label>
                  <input type="text" class="form-control" id="duree" name="duree" required>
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

<footer>
    by Liza
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleTheme = document.getElementById('toggleTheme');
toggleTheme.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    toggleTheme.classList.toggle('bi-sun-fill');
    toggleTheme.classList.toggle('bi-moon-fill');
});

document.getElementById('selectAll').addEventListener('click', function() {
    document.querySelectorAll('.selectItem').forEach(cb => cb.checked = this.checked);
});

document.getElementById('deleteSelected').addEventListener('click', function(){
    const ids = Array.from(document.querySelectorAll('.selectItem:checked')).map(cb => cb.value);
    if(ids.length > 0){
        if(confirm("Voulez-vous vraiment supprimer les matières sélectionnées ?")){
            fetch("{{ route('matieres.deleteMultiple') }}", {
                method: 'POST',
                headers: {'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                body: JSON.stringify({ ids: ids })
            })
            .then(res => res.json())
            .then(data => location.reload());
        }
    } else {
        alert("Veuillez sélectionner au moins une matière.");
    }
});
</script>

</body>
</html>


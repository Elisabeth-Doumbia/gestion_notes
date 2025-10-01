{{-- resources/views/enseignants/index.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Page Enseignants</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }

.topbar {
    display: flex; justify-content: flex-start; align-items: center;
    padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    position: sticky; top: 0; z-index: 1000; transition: background-color 0.3s;
}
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
    Page Enseignants
</div>

{{-- Carte unique pour Gestion des enseignants --}}
<div class="cards-container">
    <a href="#enseignants" class="card-custom"><h5>Gestion des enseignants</h5></a>
</div>

{{-- Section Gestion des enseignants --}}
<div class="container table-section" id="enseignants">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Gestion des enseignants</h3>
        <div class="d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEnseignantModal">+ New</button>
            <button class="btn btn-danger" id="deleteSelected">Delete</button>
        </div>
    </div>

    {{-- Recherche --}}
    <form class="d-flex justify-content-end mb-3" action="{{ route('enseignants.index') }}" method="GET">
        <input type="text" name="search" class="form-control w-25 me-2" placeholder="Rechercher..." value="{{ request('search') }}">
        <button class="btn btn-secondary">Go</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>ID</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Profession</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enseignants as $enseignant)
                <tr>
                    <td><input type="checkbox" class="selectItem" value="{{ $enseignant->id }}"></td>
                    <td>{{ $enseignant->id }}</td>
                    <td>{{ $enseignant->prenom }}</td>
                    <td>{{ $enseignant->nom }}</td>
                    <td>{{ $enseignant->email }}</td>
                    <td>{{ $enseignant->profession ?? '-' }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('enseignants.edit', $enseignant->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('enseignants.destroy', $enseignant->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Aucun enseignant disponible.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Showing {{ $enseignants->firstItem() ?? 0 }} to {{ $enseignants->lastItem() ?? 0 }} of {{ $enseignants->total() ?? 0 }} enseignants
        </div>
        <div>
            {{ $enseignants->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- Modal Ajouter un enseignant --}}
<div class="modal fade" id="addEnseignantModal" tabindex="-1" aria-labelledby="addEnseignantModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('enseignants.store') }}">
        @csrf
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addEnseignantModalLabel">Ajouter un enseignant</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
              <div class="mb-3">
                  <label for="prenom" class="form-label">Prénom</label>
                  <input type="text" class="form-control" id="prenom" name="prenom" required>
              </div>
              <div class="mb-3">
                  <label for="nom" class="form-label">Nom</label>
                  <input type="text" class="form-control" id="nom" name="nom" required>
              </div>
              <div class="mb-3">
                  <label for="email" class="form-label">Email</label>
                  <input type="email" class="form-control" id="email" name="email">
              </div>
              <div class="mb-3">
                  <label for="profession" class="form-label">Profession</label>
                  <input type="text" class="form-control" id="profession" name="profession">
              </div>
              <div class="mb-3">
                  <label for="matricule" class="form-label">Matricule</label>
                  <input type="password" class="form-control" id="matricule" name="matricule">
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

{{-- Footer --}}
<footer>
    by Liza
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle mode sombre
    const toggleTheme = document.getElementById('toggleTheme');
    toggleTheme.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        if(document.body.classList.contains('dark-mode')){
            toggleTheme.classList.replace('bi-moon-fill','bi-sun-fill');
        } else {
            toggleTheme.classList.replace('bi-sun-fill','bi-moon-fill');
        }
    });

    // Select All
    document.getElementById('selectAll').addEventListener('click', function() {
        document.querySelectorAll('.selectItem').forEach(cb => cb.checked = this.checked);
    });

    // Delete multiple
    document.getElementById('deleteSelected').addEventListener('click', function(){
        const ids = Array.from(document.querySelectorAll('.selectItem:checked')).map(cb => cb.value);
        if(ids.length > 0){
            if(confirm("Voulez-vous vraiment supprimer les enseignants sélectionnés ?")){
                fetch("{{ route('enseignants.deleteMultiple') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type':'application/json',
                        'X-CSRF-TOKEN':'{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ ids: ids })
                })
                .then(res => res.json())
                .then(data => location.reload());
            }
        } else {
            alert("Veuillez sélectionner au moins un enseignant.");
        }
    });
</script>

</body>
</html>


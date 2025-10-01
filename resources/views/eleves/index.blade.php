{{-- resources/views/eleves/index.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Étudiants</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }
body.dark-mode { background-color: #121212; color: #f5f5f5; }

.topbar {
    display: flex; justify-content: flex-start; align-items: center; gap: 15px;
    padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    position: sticky; top: 0; z-index: 1000;
}
.topbar .icon { cursor: pointer; font-size: 1.2rem; color: #333; transition: color 0.3s; }
.topbar .icon:hover { color: #4caf50; }

.header { padding: 30px 20px; text-align: center; font-weight: bold; font-size: 2rem; color: #333; }

.cards-container { display: flex; justify-content: center; padding: 20px; }
.card-custom { background-color: white; color: #333; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); padding: 15px 20px; text-align: center; cursor: pointer; transition: all 0.3s; }
.card-custom:hover { background-color: #4caf50; color: white; transform: translateY(-3px); }
a.card-custom { text-decoration: none; }

.table-section { margin-top: 20px; }
.table-responsive { box-shadow: 0 2px 6px rgba(0,0,0,0.1); border-radius: 10px; padding: 10px; background-color: white; }

body.dark-mode .topbar { background-color: #1f1f1f; }
body.dark-mode .card-custom { background-color: #1f1f1f; color: #f5f5f5; }
body.dark-mode .card-custom:hover { background-color: #4caf50; color: white; }
body.dark-mode .header { color: #f5f5f5; }
body.dark-mode .table-responsive { background-color: #1f1f1f; color: #f5f5f5; }

footer { text-align: center; padding: 15px; background-color: #f1f1f1; margin-top: 50px; }
</style>
</head>
<body>

{{-- Topbar --}}
<div class="topbar">
    <a href="{{ route('home') }}" class="btn btn-secondary me-3">← Accueil</a>
    <i class="bi bi-moon-fill icon" id="toggleTheme" title="Mode sombre"></i>
    <i class="bi bi-calendar-fill icon" id="openCalendar" title="Calendrier"></i>
    <i class="bi bi-bell-fill icon" title="Notifications"></i>
    <i class="bi bi-person-circle icon" title="Profil"></i>
</div>

{{-- Header --}}
<div class="header">Gestion des Étudiants</div>

{{-- Carte unique --}}
<div class="cards-container">
    <a href="#eleves" class="card-custom"><h5>Accéder à la liste</h5></a>
</div>

{{-- Section élèves --}}
<div class="container table-section" id="eleves">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Liste des étudiants</h3>
        <div class="d-flex gap-2">
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addEleveModal">+ New</button>
            <button class="btn btn-danger" id="deleteSelected">Delete</button>
        </div>
    </div>

    {{-- Recherche --}}
    <form class="d-flex justify-content-end mb-3" action="{{ route('eleves.index') }}" method="GET">
        <input type="text" name="search" class="form-control w-25 me-2" placeholder="Rechercher..." value="{{ request('search') }}">
        <button class="btn btn-secondary">Go</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>Matricule</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Numéro d’urgence</th>
                    <th>Classe</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($eleves as $eleve)
                <tr>
                    <td><input type="checkbox" class="selectItem" value="{{ $eleve->id }}"></td>
                    <td>{{ $eleve->matricule }}</td>
                    <td>{{ $eleve->prenom }}</td>
                    <td>{{ $eleve->nom }}</td>
                    <td>{{ $eleve->email ?? '-' }}</td>
                    <td>{{ $eleve->telephone ?? '-' }}</td>
                    <td>{{ $eleve->numero_urgence ?? '-' }}</td>
                    <td>{{ $eleve->classe->nom ?? '-' }}</td>
                    <td>
                        @if($eleve->notes->count() > 0)
                        <ul class="list-unstyled mb-0">
                            @foreach($eleve->notes as $note)
                                <li>{{ $note->matiere->nom ?? '-' }} : <strong>{{ $note->valeur }}</strong></li>
                            @endforeach
                        </ul>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('eleves.edit', $eleve->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('eleves.destroy', $eleve->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">Aucun élève disponible.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Showing {{ $eleves->firstItem() ?? 0 }} to {{ $eleves->lastItem() ?? 0 }} of {{ $eleves->total() ?? 0 }} élèves
        </div>
        <div>
            {{ $eleves->withQueryString()->links() }}
        </div>
    </div>
</div>

{{-- Modal Ajouter un élève --}}
<div class="modal fade" id="addEleveModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <form action="{{ route('eleves.store') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Ajouter un élève</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Matricule</label><input type="text" name="matricule" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Prénom</label><input type="text" name="prenom" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Nom</label><input type="text" name="nom" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Numéro d’urgence</label><input type="text" name="numero_urgence" class="form-control"></div>
            <div class="col-md-6"><label class="form-label">Classe</label>
              <select name="classe_id" class="form-control" required>
                <option value="">-- Sélectionner --</option>
                @foreach($classes as $classe)
                  <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <hr class="my-3">
          <h5>Notes</h5>
          <div id="notesContainer">
            <div class="row g-3 note-row">
              <div class="col-md-6">
                <label class="form-label">Matière</label>
                <select name="notes[0][matiere_id]" class="form-control">
                  <option value="">-- Sélectionner --</option>
                  @foreach($matieres as $matiere)
                    <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label">Note</label>
                <input type="number" step="0.01" name="notes[0][valeur]" class="form-control">
              </div>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-outline-primary mt-2" id="addNoteRow">+ Ajouter une note</button>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
      </div>
    </form>
  </div>
</div>

{{-- Modal calendrier --}}
<div class="modal fade" id="calendarModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Calendrier</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="date" class="form-control">
      </div>
    </div>
  </div>
</div>

{{-- Footer --}}
<footer>
    by Liza
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Mode sombre
document.getElementById('toggleTheme').addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
});

// Calendrier
document.getElementById('openCalendar').addEventListener('click', () => {
    new bootstrap.Modal(document.getElementById('calendarModal')).show();
});

// Sélectionner tout
document.getElementById('selectAll').addEventListener('change', function() {
    document.querySelectorAll('.selectItem').forEach(cb => cb.checked = this.checked);
});

// Notes dynamiques
let noteIndex = 1;
document.getElementById('addNoteRow').addEventListener('click', () => {
    const container = document.getElementById('notesContainer');
    const newRow = document.createElement('div');
    newRow.classList.add('row', 'g-3', 'note-row');
    newRow.innerHTML = `
        <div class="col-md-6">
            <label class="form-label">Matière</label>
            <select name="notes[${noteIndex}][matiere_id]" class="form-control">
                <option value="">-- Sélectionner --</option>
                @foreach($matieres as $matiere)
                    <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label">Note</label>
            <input type="number" step="0.01" name="notes[${noteIndex}][valeur]" class="form-control">
        </div>
        <div class="col-md-1 d-flex align-items-end">
            <button type="button" class="btn btn-danger btn-sm remove-note">&times;</button>
        </div>
    `;
    container.appendChild(newRow);
    noteIndex++;
    newRow.querySelector('.remove-note').addEventListener('click', () => newRow.remove());
});
</script>

</body>
</html>





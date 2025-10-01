<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestion des Notes</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }
body.dark-mode { background-color: #121212; color: #f5f5f5; }
.topbar { display: flex; justify-content: flex-start; align-items: center; gap: 15px; padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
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
<div class="header">Gestion des Notes</div>

{{-- Carte --}}
<div class="cards-container">
    <a href="#notes" class="card-custom"><h5>Accéder à la liste</h5></a>
</div>

{{-- Section Notes --}}
<div class="container table-section" id="notes">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Liste des notes</h3>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addNoteModal">+ Nouvelle note</button>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Élève</th>
                    <th>Matière</th>
                    <th>Devoir</th>
                    <th>Examen</th>
                    <th>Moyenne</th>
                    <th>Période</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notes as $note)
                <tr>
                    <td>{{ $note->id }}</td>
                    <td>{{ $note->eleve->prenom }} {{ $note->eleve->nom }}</td>
                    <td>{{ $note->matiere->nom ?? '-' }}</td>
                    <td>{{ $note->note_devoir ?? '-' }}</td>
                    <td>{{ $note->note_examen ?? '-' }}</td>
                    <td><strong>{{ number_format((($note->note_devoir ?? 0) + ($note->note_examen ?? 0)) / 2, 2) }}</strong></td>
                    <td>{{ $note->periode }}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('notes.destroy', $note->id) }}" method="POST" onsubmit="return confirm('Supprimer cette note ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Aucune note enregistrée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            Affichage {{ $notes->firstItem() ?? 0 }} à {{ $notes->lastItem() ?? 0 }} sur {{ $notes->total() ?? 0 }} notes
        </div>
        <div>
            {{ $notes->links() }}
        </div>
    </div>
</div>

{{-- Modal Ajouter une Note --}}
<div class="modal fade" id="addNoteModal" tabindex="-1">
  <div class="modal-dialog">
    <form action="{{ route('notes.store') }}" method="POST">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Ajouter une note</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Élève</label>
            <select name="eleve_id" class="form-control" required>
              <option value="">-- Sélectionner --</option>
              @foreach($eleves as $eleve)
                <option value="{{ $eleve->id }}">{{ $eleve->prenom }} {{ $eleve->nom }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Matière</label>
            <select name="matiere_id" class="form-control" required>
              <option value="">-- Sélectionner --</option>
              @foreach($matieres as $matiere)
                <option value="{{ $matiere->id }}">{{ $matiere->nom }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Devoir</label>
            <input type="number" name="note_devoir" step="0.01" max="20" min="0" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Examen</label>
            <input type="number" name="note_examen" step="0.01" max="20" min="0" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Période</label>
            <input type="text" name="periode" class="form-control" value="Trimestre 1" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-primary">Enregistrer</button>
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
document.getElementById('toggleTheme').addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
});
</script>

</body>
</html>

{{-- resources/views/bulletins/index.blade.php --}}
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

.topbar {
    display: flex; justify-content: flex-end; align-items: center;
    padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    position: sticky; top: 0; z-index: 1000; transition: background-color 0.3s;
}
.topbar .icon { font-size: 1.3rem; margin-left: 20px; cursor: pointer; color: #333; transition: color 0.3s; }
.topbar .icon:hover { color: #4caf50; }

.header { padding: 40px 20px; text-align: center; font-weight: bold; font-size: 2rem; color: #333; }

.table-section { margin-top: 50px; }
.table-responsive { box-shadow: 0 2px 6px rgba(0,0,0,0.1); border-radius: 10px; padding: 10px; background-color: white; }

footer { text-align: center; padding: 15px; background-color: #f1f1f1; margin-top: 50px; }

body.dark-mode { background-color: #121212; color: #f5f5f5; }
body.dark-mode .topbar { background-color: #1f1f1f; }
body.dark-mode .header { color: #f5f5f5; }
body.dark-mode .table-responsive { background-color: #1f1f1f; color: #f5f5f5; }
</style>
</head>
<body>

{{-- Topbar --}}
<div class="topbar">
    <i class="bi bi-moon-fill icon" id="toggleTheme" title="Mode sombre"></i>
    <i class="bi bi-person-circle icon" title="Profil"></i>
</div>

{{-- Header --}}
<div class="header">
    Gestion des Bulletins
</div>

{{-- Section Bulletins --}}
<div class="container table-section">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Liste des Bulletins</h3>
        <button class="btn btn-success" id="genererSelected">Générer</button>
    </div>

    {{-- Recherche --}}
    <form class="d-flex justify-content-end mb-3" action="{{ route('bulletins.index') }}" method="GET">
        <input type="text" name="search" class="form-control w-25 me-2" placeholder="Rechercher..." value="{{ request('search') }}">
        <button class="btn btn-secondary">Go</button>
    </form>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th><input type="checkbox" id="selectAll"></th>
                    <th>Code</th>
                    <th>Prénom</th>
                    <th>Nom</th>
                    <th>Classe</th>
                    <th>Moyenne Générale</th>
                    <th>Mention</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bulletins as $bulletin)
                <tr>
                    <td><input type="checkbox" class="selectItem" value="{{ $bulletin->id }}"></td>
                    <td>{{ $bulletin->eleve->matricule }}</td>
                    <td>{{ $bulletin->eleve->prenom }}</td>
                    <td>{{ $bulletin->eleve->nom }}</td>
                    <td>{{ $bulletin->classe->nom }}</td>
                    <td>{{ $bulletin->moyenne_generale ?? '-' }}</td>
                    <td>{{ $bulletin->mention ?? '-' }}</td>
                    <td>
                        <form action="{{ route('bulletins.generer', $bulletin->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-success">Générer</button>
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
            Showing {{ $bulletins->firstItem() ?? 0 }} to {{ $bulletins->lastItem() ?? 0 }} of {{ $bulletins->total() ?? 0 }} bulletins
        </div>
        <div>
            {{ $bulletins->withQueryString()->links() }}
        </div>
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

    // Générer plusieurs bulletins
    document.getElementById('genererSelected').addEventListener('click', function(){
        const ids = Array.from(document.querySelectorAll('.selectItem:checked')).map(cb => cb.value);
        if(ids.length > 0){
            if(confirm("Voulez-vous vraiment générer les bulletins sélectionnés ?")){
                ids.forEach(id => {
                    fetch(`/bulletins/generer/${id}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type':'application/json',
                            'X-CSRF-TOKEN':'{{ csrf_token() }}'
                        }
                    }).then(res => res.json())
                      .then(data => location.reload());
                });
            }
        } else {
            alert("Veuillez sélectionner au moins un bulletin.");
        }
    });
</script>

</body>
</html>


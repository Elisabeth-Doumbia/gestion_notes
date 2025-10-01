<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Générer des Bulletins</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; transition: background-color 0.3s, color 0.3s; }
.topbar { display: flex; justify-content: flex-end; align-items: center; padding: 10px 20px; background-color: white; box-shadow: 0 2px 4px rgba(0,0,0,0.1); position: sticky; top: 0; z-index: 1000; }
.topbar .icon { font-size: 1.3rem; margin-left: 20px; cursor: pointer; color: #333; transition: color 0.3s; }
.topbar .icon:hover { color: #4caf50; }
.header { padding: 40px 20px; text-align: center; font-weight: bold; font-size: 2rem; color: #333; }
.form-section { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); }
button { width: 100%; }
body.dark-mode { background-color: #121212; color: #f5f5f5; }
body.dark-mode .topbar { background-color: #1f1f1f; }
body.dark-mode .header { color: #f5f5f5; }
body.dark-mode .form-section { background-color: #1f1f1f; color: #f5f5f5; }
</style>
</head>
<body>

{{-- Topbar --}}
<div class="topbar">
    <i class="bi bi-moon-fill icon" id="toggleTheme" title="Mode sombre"></i>
    <i class="bi bi-person-circle icon" title="Profil"></i>
</div>

{{-- Header --}}
<div class="header">Générer des Bulletins</div>

{{-- Formulaire --}}
<div class="form-section">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('bulletins.store') }}" method="POST">
        @csrf

        {{-- Sélection de la classe --}}
        <div class="mb-3">
            <label for="classe_id" class="form-label">Classe</label>
            <select name="classe_id" id="classe_id" class="form-select" required>
                <option value="">-- Sélectionner une classe --</option>
                @foreach($classes as $classe)
                    <option value="{{ $classe->id }}">{{ $classe->nom }}</option>
                @endforeach
            </select>
        </div>

        {{-- Sélection de l'année --}}
        <div class="mb-3">
            <label for="annee" class="form-label">Année scolaire</label>
            <select name="annee" id="annee" class="form-select" required>
                <option value="">-- Sélectionner une année --</option>
                @foreach($annees as $annee)
                    <option value="{{ $annee }}">{{ $annee }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Générer les Bulletins</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const toggleTheme = document.getElementById('toggleTheme');
toggleTheme.addEventListener('click', () => {
    document.body.classList.toggle('dark-mode');
    if(document.body.classList.contains('dark-mode')){
        toggleTheme.classList.replace('bi-moon-fill','bi-sun-fill');
    } else {
        toggleTheme.classList.replace('bi-sun-fill','bi-moon-fill');
    }
});
</script>

</body>
</html>

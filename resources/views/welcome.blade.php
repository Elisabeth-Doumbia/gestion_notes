{{-- resources/views/welcome.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Gestion</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            transition: background-color 0.3s, color 0.3s;
        }

        /* Topbar */
        .topbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding: 10px 20px;
            background-color: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
            transition: background-color 0.3s;
        }
        .topbar .icon {
            font-size: 1.3rem;
            margin-left: 20px;
            cursor: pointer;
            color: #333;
            transition: color 0.3s;
        }
        .topbar .icon:hover {
            color: #4caf50;
        }

        /* Header */
        .header {
            padding: 40px 20px;
            text-align: center;
            font-weight: bold;
            font-size: 2rem;
            color: #333;
            transition: color 0.3s;
        }

        /* Cartes */
        .card-custom {
            background-color: white;
            color: #333;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            min-width: 160px;
        }
        .card-custom:hover {
            background-color: #4caf50;
            color: white;
            transform: translateY(-3px);
        }
        .cards-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            padding: 20px;
        }
        .card-custom h5 {
            margin-top: 10px;
            font-size: 1rem;
        }
        a.card-custom {
            text-decoration: none;
        }

        /* Mode sombre */
        body.dark-mode {
            background-color: #121212;
            color: #f5f5f5;
        }
        body.dark-mode .topbar {
            background-color: #1f1f1f;
        }
        body.dark-mode .card-custom {
            background-color: #1f1f1f;
            color: #f5f5f5;
        }
        body.dark-mode .card-custom:hover {
            background-color: #4caf50;
            color: white;
        }
        body.dark-mode .header {
            color: #f5f5f5;
        }
    </style>
</head>
<body>

    {{-- Topbar --}}
    <div class="topbar">
        <i class="bi bi-moon-fill icon" title="Mode sombre" id="toggleTheme"></i>
        <i class="bi bi-calendar-fill icon" title="Calendrier"></i>
        <i class="bi bi-bell-fill icon" title="Notifications"></i>
        <i class="bi bi-person-circle icon" title="Profil"></i>
    </div>

    {{-- Header --}}
    <div class="header">
        Bienvenue dans la Gestion de note et bulletin scolaire
    </div>

    {{-- Sections principales --}}
    <div class="cards-container">
        <a href="{{ url('/eleves') }}" class="card-custom">
            <i class="bi bi-people-fill fs-2"></i>
            <h5>Gestion des étudiants</h5>
        </a>
        <a href="{{ url('/enseignants') }}" class="card-custom">
            <i class="bi bi-person-badge-fill fs-2"></i>
            <h5>Gestion des enseignants</h5>
        </a>
        <a href="{{ url('/classes') }}" class="card-custom">
            <i class="bi bi-building fs-2"></i>
            <h5>Gestion des classes</h5>
        </a>
        <a href="{{ url('/matieres') }}" class="card-custom">
            <i class="bi bi-journal-text fs-2"></i>
            <h5>Gestion des matières</h5>
        </a>
        <a href="{{ url('/notes') }}" class="card-custom">
            <i class="bi bi-pencil-square fs-2"></i>
            <h5>Gestion des notes</h5>
        </a>
        <a href="{{ url('/bulletins') }}" class="card-custom">
            <i class="bi bi-file-earmark-text-fill fs-2"></i>
            <h5>Gestion des bulletins</h5>
        </a>
    </div>

    <!-- JS Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JS mode sombre -->
    <script>
        const toggleTheme = document.getElementById('toggleTheme');
        toggleTheme.addEventListener('click', () => {
            document.body.classList.toggle('dark-mode');
            // changer l'icône moon / sun
            if(document.body.classList.contains('dark-mode')){
                toggleTheme.classList.remove('bi-moon-fill');
                toggleTheme.classList.add('bi-sun-fill');
            } else {
                toggleTheme.classList.remove('bi-sun-fill');
                toggleTheme.classList.add('bi-moon-fill');
            }
        });
    </script>
</body>
</html>


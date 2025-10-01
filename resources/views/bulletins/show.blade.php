<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin de {{ $bulletin->eleve->nom }} {{ $bulletin->eleve->prenom }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .header-title {
            font-size: 1.6rem;
            font-weight: bold;
        }
        .table th {
            background-color: #0d6efd;
            color: white;
        }
        .btn-custom {
            border-radius: 10px;
            padding: 8px 18px;
        }
    </style>
</head>
<body>
    <div class="container my-5">

        <div class="card">
            <div class="card-header bg-primary text-white text-center">
                <h2 class="mb-0">Bulletin de {{ $bulletin->eleve->nom }} {{ $bulletin->eleve->prenom }}</h2>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-person-badge"></i> Élève :</strong> {{ $bulletin->eleve->nom }} {{ $bulletin->eleve->prenom }}</p>
                        <p><strong><i class="bi bi-building"></i> Classe :</strong> {{ $bulletin->classe->nom }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong><i class="bi bi-calendar3"></i> Année scolaire :</strong> {{ $bulletin->annee_scolaire }}</p>
                        <p><strong><i class="bi bi-star"></i> Mention :</strong> {{ $bulletin->mention }}</p>
                    </div>
                </div>

                <div class="alert alert-info text-center">
                    <strong>Moyenne Générale :</strong> {{ $bulletin->moyenne_generale }}/20
                </div>

                <h4 class="mt-4 mb-3"><i class="bi bi-journal-text"></i> Notes par matière</h4>
                <table class="table table-bordered table-striped text-center align-middle">
                    <thead>
                        <tr>
                            <th>Matière</th>
                            <th>Note</th>
                            <th>Coefficient</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bulletin->eleve->notes as $note)
                            <tr>
                                <td>{{ $note->matiere->nom }}</td>
                                <td>{{ $note->valeur }}</td>
                                <td>{{ $note->matiere->coefficient }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('bulletins.index') }}" class="btn btn-secondary btn-custom">
                        <i class="bi bi-arrow-left-circle"></i> Retour
                    </a>
                    <a href="#" class="btn btn-success btn-custom">
                        <i class="bi bi-file-earmark-pdf"></i> Télécharger en PDF
                    </a>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

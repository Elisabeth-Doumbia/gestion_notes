{{-- resources/views/matieres/edit.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier la Matière</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .btn-custom {
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card p-4">
                <div class="card-body">
                    <h3 class="mb-4 text-center text-primary">
                        <i class="bi bi-pencil-square"></i> Modifier la Matière
                    </h3>

                    <form action="{{ route('matieres.update', $matiere->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="code" class="form-label">Code</label>
                            <input type="text" name="code" id="code" class="form-control" 
                                   value="{{ old('code', $matiere->code) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control" 
                                   value="{{ old('nom', $matiere->nom) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="coefficient" class="form-label">Coefficient</label>
                            <input type="number" name="coefficient" id="coefficient" class="form-control" 
                                   value="{{ old('coefficient', $matiere->coefficient) }}" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label for="duree" class="form-label">Durée (heures)</label>
                            <input type="number" name="duree" id="duree" class="form-control" 
                                   value="{{ old('duree', $matiere->duree) }}" min="1" required>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('matieres.index') }}" class="btn btn-secondary btn-custom">
                                <i class="bi bi-arrow-left"></i> Retour
                            </a>
                            <button type="submit" class="btn btn-success btn-custom">
                                <i class="bi bi

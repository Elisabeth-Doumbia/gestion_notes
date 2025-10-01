@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ajouter une Matière</h1>

    <form action="{{ route('matieres.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="code" class="form-label">Code</label>
            <input type="text" name="code" id="code" class="form-control" value="{{ old('code') }}" required>
        </div>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>

        <div class="mb-3">
            <label for="coefficient" class="form-label">Coefficient</label>
            <input type="number" name="coefficient" id="coefficient" class="form-control" value="{{ old('coefficient', 1) }}" min="1" required>
        </div>

        <div class="mb-3">
            <label for="duree" class="form-label">Durée (heures)</label>
            <input type="number" name="duree" id="duree" class="form-control" value="{{ old('duree', 1) }}" min="1" required>
        </div>

        <button type="submit" class="btn btn-success">Ajouter</button>
        <a href="{{ route('matieres.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="container py-6">
    <h1 class="text-2xl font-bold mb-4">Modifier la classe : {{ $classe->nom }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('classes.update', ['classe' => $classe->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nom</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $classe->nom) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Niveau (optionnel)</label>
            <input type="text" name="niveau" class="form-control" value="{{ old('niveau', $classe->niveau) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Code (optionnel)</label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $classe->code) }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Max Étudiants</label>
            <input type="number" name="max_etudiants" min="1" class="form-control" value="{{ old('max_etudiants', $classe->max_etudiants) }}">
        </div>

        <a href="{{ route('classes.index') }}" class="btn btn-secondary">Annuler</a>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection





@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">Ajouter un nouvel élève</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('eleves.store') }}" method="POST" class="space-y-6 bg-white p-6 rounded shadow-md">
        @csrf

        <div>
            <label>Matricule</label>
            <input type="text" name="matricule" value="{{ old('matricule') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <div>
            <label>Nom</label>
            <input type="text" name="nom" value="{{ old('nom') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <div>
            <label>Prénom</label>
            <input type="text" name="prenom" value="{{ old('prenom') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label>Téléphone</label>
            <input type="text" name="telephone" value="{{ old('telephone') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label>Numéro d’urgence</label>
            <input type="text" name="numero_urgence" value="{{ old('numero_urgence') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label>Date de naissance</label>
            <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label>Classe</label>
            <select name="classe_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                <option value="">-- Choisir une classe --</option>
                @foreach ($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('eleves.index') }}" class="text-gray-600 hover:underline">Annuler</a>
            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Ajouter</button>
        </div>
    </form>
</div>
@endsection

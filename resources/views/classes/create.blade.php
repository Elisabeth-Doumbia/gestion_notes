@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto py-10 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6">Ajouter une nouvelle classe</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('classes.store') }}" method="POST" class="space-y-6 bg-white p-6 rounded shadow-md">
        @csrf

        <div>
            <label class="block font-medium text-gray-700">Nom de la classe</label>
            <input type="text" name="nom" value="{{ old('nom') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <div>
            <label class="block font-medium text-gray-700">Niveau (optionnel)</label>
            <input type="text" name="niveau" value="{{ old('niveau') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div>
            <label class="block font-medium text-gray-700">Code de la classe (optionnel)</label>
            <input type="text" name="code" value="{{ old('code') }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
            <p class="text-gray-500 text-sm mt-1">Si vous ne remplissez pas le code, un code sera généré automatiquement.</p>
        </div>

        <div>
            <label class="block font-medium text-gray-700">Nombre maximum d'étudiants</label>
            <input type="number" name="max_etudiants" value="{{ old('max_etudiants', 30) }}" min="1" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        </div>

        <div class="flex justify-between items-center">
            <a href="{{ route('classes.index') }}" class="text-gray-600 hover:underline">Annuler</a>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Ajouter</button>
        </div>
    </form>
</div>
@endsection



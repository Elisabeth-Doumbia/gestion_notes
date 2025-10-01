@extends('layouts.app')

@section('title', 'Ajouter un enseignant')

@section('content')
<div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Ajouter un nouvel enseignant</h1>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('enseignants.store') }}" method="POST" class="bg-white p-6 rounded shadow-md space-y-4">
        @csrf

        <div>
            <label for="matricule" class="block font-medium text-gray-700">Matricule</label>
            <input type="text" name="matricule" id="matricule" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" 
                   value="{{ old('matricule') }}" required>
        </div>

        <div>
            <label for="nom" class="block font-medium text-gray-700">Nom</label>
            <input type="text" name="nom" id="nom" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" 
                   value="{{ old('nom') }}" required>
        </div>

        <div>
            <label for="prenom" class="block font-medium text-gray-700">Prénom</label>
            <input type="text" name="prenom" id="prenom" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" 
                   value="{{ old('prenom') }}" required>
        </div>

        <div>
            <label for="email" class="block font-medium text-gray-700">Email</label>
            <input type="email" name="email" id="email" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" 
                   value="{{ old('email') }}">
        </div>

        <div>
            <label for="telephone" class="block font-medium text-gray-700">Téléphone</label>
            <input type="text" name="telephone" id="telephone" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" 
                   value="{{ old('telephone') }}">
        </div>

        <div>
            <label for="profession" class="block font-medium text-gray-700">Profession</label>
            <input type="text" name="profession" id="profession" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" 
                   value="{{ old('profession') }}" required>
        </div>

        <div>
            <label for="matricule" class="block font-medium text-gray-700">Matricule</label>
            <input type="text" name="matricule" id="matricule" 
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('enseignants.index') }}" 
               class="text-gray-600 hover:underline mr-4">Annuler</a>
            <button type="submit" 
                    class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                Ajouter
            </button>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('content')
<div class="p-4">
    <h2 class="text-2xl font-bold mb-4">Mettre à jour le profil</h2>
    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')
        
        <div class="mb-4">
            <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Nom</label>
            <input type="text" name="name" id="name" value="{{ old('name', Auth::user()->name) }}" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
        </div>

        <div class="mb-4">
            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Adresse E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email) }}" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
        </div>

        <div class="mb-4">
            <label for="avatar" class="block text-gray-700 text-sm font-bold mb-2">Avatar</label>
            <div class="flex items-center mb-2">
                @if (Auth::user()->avatar_path)
                    <img src="{{ Storage::url(Auth::user()->avatar_path) }}" alt="Avatar actuel" class="rounded-full w-16 h-16 mr-4">
                @else
                    <img src="{{ asset('images/default-avatar.png') }}" alt="Avatar par défaut" class="rounded-full w-16 h-16 mr-4">
                @endif
                <input type="file" name="avatar" id="avatar" class="block w-full text-sm text-gray-500">
            </div>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
            Enregistrer les modifications
        </button>
    </form>
</div>
@endsection
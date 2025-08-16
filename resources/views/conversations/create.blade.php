@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Créer une nouvelle discussion</h1>

    <form action="{{ route('conversations.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md">
        @csrf
        
        <div class="mb-4">
            <label for="is_group" class="block text-gray-700 font-bold mb-2">Type de discussion</label>
            <select name="is_group" id="is_group" class="w-full border-gray-300 rounded-md shadow-sm">
                <option value="0">Discussion individuelle</option>
                <option value="1">Discussion de groupe</option>
            </select>
        </div>

        <div id="individual-chat" class="mb-4">
            <label for="recipient_id" class="block text-gray-700 font-bold mb-2">Choisir un contact</label>
            <select name="recipient_id" id="recipient_id" class="w-full border-gray-300 rounded-md shadow-sm">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div id="group-chat" class="mb-4 hidden">
            <label for="group_name" class="block text-gray-700 font-bold mb-2">Nom du groupe</label>
            <input type="text" name="group_name" id="group_name" class="w-full border-gray-300 rounded-md shadow-sm mb-4">
            
            <label for="recipients" class="block text-gray-700 font-bold mb-2">Choisir les membres du groupe</label>
            <select name="recipients[]" id="recipients" multiple class="w-full border-gray-300 rounded-md shadow-sm" size="5">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-blue-500 text-white font-bold py-2 px-4 rounded hover:bg-blue-700">
                Démarrer la discussion
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelector = document.getElementById('is_group');
        const individualChat = document.getElementById('individual-chat');
        const groupChat = document.getElementById('group-chat');

        typeSelector.addEventListener('change', function() {
            if (this.value === '1') {
                individualChat.classList.add('hidden');
                groupChat.classList.remove('hidden');
            } else {
                individualChat.classList.remove('hidden');
                groupChat.classList.add('hidden');
            }
        });
    });
</script>
@endsection
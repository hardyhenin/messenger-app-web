@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100">
    <!-- Sidebar des conversations -->
    <div class="w-1/4 bg-white border-r border-gray-200 flex flex-col">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="text-xl font-semibold">Discussions</h2>
            <div class="flex space-x-2">
                <a href="{{ route('conversations.create') }}" class="p-2 text-white bg-blue-500 rounded-full hover:bg-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="overflow-y-auto">
            @forelse ($conversations as $conv)
                <a href="{{ route('conversations.show', $conv) }}" class="flex items-center p-4 border-b border-gray-200 hover:bg-gray-50">
                    @if ($conv->is_group)
                        <img src="{{ asset('images/user.png') }}" alt="Avatar de groupe" class="w-12 h-12 rounded-full mr-4">
                    @else
                        <img src="{{ asset('images/user.png') }}" alt="Avatar" class="w-12 h-12 rounded-full mr-4">
                    @endif

                    <div class="overflow-hidden">
                        <div class="font-bold text-gray-800">
                            @if ($conv->is_group)
                                {{ $conv->name ?? 'Groupe de discussion' }}
                            @else
                                @php
                                    $otherParticipant = $conv->participants->firstWhere('id', '!=', Auth::id());
                                @endphp
                                {{ $otherParticipant ? $otherParticipant->name : 'Utilisateur' }}
                            @endif
                        </div>
                        <div class="text-sm text-gray-500 truncate">
                            {{ $conv->messages->last()->body ?? 'Aucun message' }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="p-4 text-center text-gray-500">
                    <p>Aucune conversation trouvée.</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Zone principale -->
    <div class="w-3/4 bg-gray-50 flex flex-col">
        <div class="p-6 text-center text-gray-500 flex-grow">
            <p>Sélectionnez une conversation pour commencer à discuter.</p>
        </div>
    </div>
</div>
@endsection

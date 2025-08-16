@extends('layouts.app')

@section('content')
<div class="flex h-screen bg-gray-100 antialiased text-gray-800">
    <!-- Sidebar des conversations -->
    <div class="flex flex-col py-8 pl-6 pr-2 w-64 bg-white flex-shrink-0">
        <div class="flex flex-row items-center justify-center h-12 w-full">
            <div class="flex items-center justify-center rounded-2xl text-blue-700 bg-blue-100 h-10 w-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                </svg>
            </div>
            <div class="ml-2 font-bold text-2xl">Messages</div>
        </div>
        <div class="flex flex-col items-center bg-blue-100 border border-gray-200 mt-4 w-full py-6 px-4 rounded-lg">
            <div class="h-20 w-20 rounded-full border overflow-hidden">
                <img src="{{ Auth::user()->avatar_path ? Storage::url(Auth::user()->avatar_path) : asset('images/user.png') }}" alt="Avatar" class="h-full w-full">
            </div>
            <div class="text-sm font-semibold mt-2">{{ Auth::user()->name }}</div>
            <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
            <div class="flex flex-row items-center mt-3">
                <div class="flex flex-col justify-center h-4 w-8 bg-blue-500 rounded-full">
                    <div class="h-3 w-3 bg-white rounded-full self-end mr-1"></div>
                </div>
                <div class="leading-none ml-1 text-xs">Actif</div>
            </div>
        </div>
        <div class="flex flex-col mt-8">
            <div class="flex flex-row items-center justify-between text-xs">
                <span class="font-bold">Discussions</span>
                <a href="{{ route('conversations.create') }}" class="p-1 rounded-full bg-blue-500 text-white hover:bg-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                </a>
            </div>
            <div id="conversations-container" class="flex flex-col space-y-1 mt-4 -mx-2 h-full overflow-y-auto">
                @forelse ($conversations as $conv)
                    <a href="{{ route('conversations.show', $conv) }}" 
                       class="conversation-link flex flex-row items-center hover:bg-gray-100 rounded-xl p-2 {{ $conv->id == $conversation->id ? 'bg-gray-100' : '' }}"
                       data-conversation-id="{{ $conv->id }}"
                    >
                        @if ($conv->is_group)
                            <img src="{{ asset('images/user.png') }}" alt="Avatar de groupe" class="flex items-center justify-center h-8 w-8 rounded-full">
                        @else
                            @php
                                $otherParticipant = $conv->participants->firstWhere('id', '!=', Auth::id());
                            @endphp
                            @if ($otherParticipant)
                                <img src="{{ $otherParticipant->avatar_path ? Storage::url($otherParticipant->avatar_path) : asset('images/user.png') }}" alt="Avatar" class="flex items-center justify-center h-8 w-8 rounded-full">
                            @else
                                <img src="{{ asset('images/user.png.png') }}" alt="Avatar de groupe" class="flex items-center justify-center h-8 w-8 rounded-full">
                            @endif
                        @endif
                        <div class="ml-2 text-sm font-semibold truncate">{{ $conv->is_group ? ($conv->name ?? 'Groupe de discussion') : ($otherParticipant ? $otherParticipant->name : 'Utilisateur introuvable') }}</div>
                    </a>
                @empty
                     <div class="p-2 text-center text-gray-500 text-sm">
                        <p>Aucune conversation trouvée.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Contenu principal (zone de chat) -->
    <div class="flex flex-col flex-auto h-full p-6">
        <div class="flex flex-col flex-auto flex-shrink-0 rounded-2xl bg-white h-full p-4">
            <!-- Section de diagnostic pour le lien symbolique -->
            @if (!File::exists(public_path('storage')))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Problème détecté :</strong>
                    <span class="block sm:inline">Le lien symbolique "public/storage" est manquant.</span>
                    <span class="block sm:inline">Pour le corriger, exécutez la commande suivante dans le terminal : <code>php artisan storage:link</code></span>
                </div>
            @endif
            <!-- En-tête de la conversation -->
            <div class="flex flex-row items-center justify-between border-b pb-4">
                <div class="flex items-center">
                    @if ($conversation->is_group)
                        <img src="{{ asset('images/user.png') }}" alt="Avatar de groupe" class="w-10 h-10 rounded-full mr-4">
                        <h3 class="font-bold text-lg text-gray-700">
                            {{ $conversation->name ?? 'Groupe de discussion' }}
                        </h3>
                    @else
                        @php
                            $otherParticipant = $conversation->participants->firstWhere('id', '!=', Auth::id());
                        @endphp
                        @if ($otherParticipant)
                            <img src="{{ $otherParticipant->avatar_path ? Storage::url($otherParticipant->avatar_path) : asset('images/user.png') }}" alt="Avatar" class="w-10 h-10 rounded-full mr-4">
                            <h3 class="font-bold text-lg text-gray-700">
                                {{ $otherParticipant->name }}
                            </h3>
                        @else
                            <img src="{{ asset('images/user.png') }}" alt="Avatar de groupe" class="w-10 h-10 rounded-full mr-4">
                            <h3 class="font-bold text-lg text-gray-700">
                                Utilisateur introuvable
                            </h3>
                        @endif
                    @endif
                </div>
                
                <!-- Bouton de suppression de la conversation -->
                <form action="{{ route('conversations.destroy', $conversation) }}" method="POST" id="delete-conversation-form" class="hidden">
                    @csrf
                    @method('DELETE')
                </form>
                <button type="button" id="delete-conversation-button" class="p-2 text-red-500 hover:text-red-700 hidden lg:block">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 1.834a2.25 2.25 0 00-2.244-2.007H8.625a2.25 2.25 0 00-2.244 2.007L4.24 5.794m13.254.606c1.17 0 2.256.324 3.018.875a.75.75 0 010 1.342c-.762.551-1.848.875-3.018.875H5.825c-1.17 0-2.256-.324-3.018-.875a.75.75 0 010-1.342c.762-.551-1.848-.875-3.018-.875H5.825z" />
                    </svg>
                </button>
            </div>
            
            <!-- Zone d'affichage des messages -->
            <div id="messages-container" class="flex flex-col space-y-4 p-4 overflow-y-auto max-h-[60vh] rounded-xl bg-gradient-to-br from-white via-indigo-50 to-purple-100 border border-gray-300 shadow-md">
    @foreach ($messages as $message)
        <div class="flex {{ $message->user_id == Auth::id() ? 'justify-end' : 'justify-start' }}">
            <div class="flex items-start {{ $message->user_id == Auth::id() ? 'flex-row-reverse' : '' }}">
                <!-- Avatar -->
                <div class="h-10 w-10 rounded-full overflow-hidden">
                    @if ($message->user_id == Auth::id())
                        <img src="{{ Auth::user()->avatar_path ? Storage::url(Auth::user()->avatar_path) : asset('images/user.png') }}" alt="Avatar" class="h-full w-full object-cover">
                    @else
                        @php
                            $otherParticipant = $conversation->participants->firstWhere('id', $message->user_id);
                        @endphp
                        <img src="{{ $otherParticipant->avatar_path ? Storage::url($otherParticipant->avatar_path) : asset('images/user.png') }}" alt="Avatar" class="h-full w-full object-cover">
                    @endif
                </div>

                <!-- Message bubble -->
                <div class="text-sm p-4 rounded-xl shadow-md max-w-sm {{ $message->user_id == Auth::id() ? 'bg-blue-500 text-white mr-3' : 'bg-gray-100 text-gray-800 ml-3' }}">
                    @if ($message->envoi_de_photo)
                        <img src="{{ Storage::url($message->envoi_de_photo) }}" alt="Image du message" class="w-full rounded-lg mb-2">
                    @endif
                    @if ($message->body)
                        <p>{{ $message->body }}</p>
                    @endif
                    @if ($message->user_id != Auth::id())
                        <p class="text-xs text-gray-500 mt-2 text-right">{{ $otherParticipant->name }}</p>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>

            
            <!-- Formulaire d'envoi de message -->
            <div class="border-t-2 border-gray-200 px-4 pt-4 mb-2">
                <form id="message-form" action="{{ route('messages.store', $conversation) }}" method="POST" class="flex flex-col items-center" enctype="multipart/form-data">
                    @csrf
                    <!-- Champ d'upload d'image caché -->
                    <input type="file" name="image" id="image-upload" class="hidden" accept="image/*">
                    
                    <!-- Conteneur principal pour les contrôles d'envoi -->
                    <div class="flex w-full items-center">
                        <!-- Bouton pour l'upload d'image -->
                        <label for="image-upload" class="flex-shrink-0 p-2 text-gray-500 hover:text-blue-500 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5a.75.75 0 00-.75.75v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75zM12 4.5A.75.75 0 0011.25 5.25v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75zM12 4.5a.75.75 0 00-.75.75v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75zM12 4.5A.75.75 0 0011.25 5.25v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75zM12 4.5a.75.75 0 00-.75.75v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75zM12 4.5A.75.75 0 0011.25 5.25v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75zM12 4.5a.75.75 0 00-.75.75v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75zM12 4.5A.75.75 0 0011.25 5.25v7.5a.75.75 0 001.5 0v-7.5a.75.75 0 00-.75-.75z" />
                            </svg>
                        </label>
                        <div id="image-preview" class="ml-2 hidden">
                            <img id="preview-image" src="#" alt="Aperçu de l'image" class="w-16 h-16 rounded-md object-cover">
                            <button type="button" id="remove-image" class="text-red-500 hover:text-red-700 text-xs mt-1">Retirer</button>
                        </div>
                        <div class="relative flex-grow">
                            <input type="text" name="body" id="message-body" placeholder="Écrire un message..." class="w-full h-10 rounded-full focus:outline-none focus:ring focus:border-blue-300 pl-5 pr-16 text-gray-600 border border-gray-300">
                        </div>
                        <button type="submit" id="send-button" class="ml-4 p-2 bg-blue-500 text-white rounded-full hover:bg-blue-600 flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L6 12zm0 0h12" />
                            </svg>
                        </button>
                        <!-- Loading Indicator -->
                        <div id="loading-indicator" class="ml-4 hidden">
                            <div class="animate-spin rounded-full h-6 w-6 border-t-2 border-b-2 border-blue-500"></div>
                        </div>
                    </div>
                    <!-- Zone d'erreur pour les messages de validation -->
                    <div id="validation-errors" class="text-red-500 text-sm mt-2 hidden w-full"></div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Menus contextuels (cachés par défaut) -->
<div id="message-context-menu" class="fixed z-50 bg-white shadow-lg rounded-md border border-gray-200 hidden">
    <a href="#" id="delete-message-link" class="block px-4 py-2 text-sm text-red-500 hover:bg-gray-100">Supprimer</a>
    <a href="#" id="edit-message-link" class="block px-4 py-2 text-sm text-blue-500 hover:bg-gray-100">Modifier</a>
</div>

<div id="conversation-context-menu" class="fixed z-50 bg-white shadow-lg rounded-md border border-gray-200 hidden">
    <a href="#" id="delete-conversation-link" class="block px-4 py-2 text-sm text-red-500 hover:bg-gray-100">Supprimer</a>
</div>


<!-- Modales de confirmation (cachées par défaut) -->
<div id="delete-message-confirmation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
        <h3 class="text-lg font-semibold mb-4">Confirmer la suppression</h3>
        <p class="text-gray-700 mb-4">Êtes-vous sûr de vouloir supprimer ce message ? Cette action est irréversible.</p>
        <div class="flex justify-end space-x-2">
            <button id="cancel-delete-message" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Annuler</button>
            <button id="confirm-delete-message" class="px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600">Supprimer</button>
        </div>
    </div>
</div>

<div id="edit-message-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
        <h3 class="text-lg font-semibold mb-4">Modifier le message</h3>
        <textarea id="edit-message-body" class="w-full p-2 border border-gray-300 rounded-md mb-4 resize-none" rows="4"></textarea>
        <div class="flex justify-end space-x-2">
            <button id="cancel-edit" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Annuler</button>
            <button id="confirm-edit" class="px-4 py-2 text-white bg-blue-500 rounded-md hover:bg-blue-600">Sauvegarder</button>
        </div>
    </div>
</div>

<div id="delete-conversation-confirmation-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white p-6 rounded-lg shadow-xl max-w-sm w-full">
        <h3 class="text-lg font-semibold mb-4">Confirmer la suppression</h3>
        <p class="text-gray-700 mb-4">Êtes-vous sûr de vouloir supprimer cette conversation et tous ses messages ? Cette action est irréversible.</p>
        <div class="flex justify-end space-x-2">
            <button id="cancel-delete-conversation" class="px-4 py-2 text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">Annuler</button>
            <button id="confirm-delete-conversation" class="px-4 py-2 text-white bg-red-500 rounded-md hover:bg-red-600">Supprimer</button>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const messageForm = document.getElementById('message-form');
        const messageBody = document.getElementById('message-body');
        const imageUpload = document.getElementById('image-upload');
        const sendButton = document.getElementById('send-button');
        const loadingIndicator = document.getElementById('loading-indicator');
        const messagesContainer = document.getElementById('messages-container');
        const imagePreview = document.getElementById('image-preview');
        const previewImage = document.getElementById('preview-image');
        const removeImageButton = document.getElementById('remove-image');
        const validationErrors = document.getElementById('validation-errors');

        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

        function appendMessage(message) {
            const isSelf = message.user_id == {{ Auth::id() }};
            const bubbleHtml = `
                <div class="col-start-1 col-end-8 p-3 rounded-lg flex ${isSelf ? 'justify-end' : 'justify-start'}" data-message-id="${message.id}">
                    <div class="flex flex-row items-start ${isSelf ? 'flex-row-reverse' : ''}">
                        <div class="flex items-center justify-center h-10 w-10 rounded-full flex-shrink-0">
                            <img src="${message.user_avatar}" alt="Avatar" class="h-full w-full rounded-full">
                        </div>
                        <div 
                            class="message-bubble relative text-sm p-4 border-gray-200 shadow-md rounded-xl
                            ${isSelf ? 'bg-blue-500 text-white mr-3' : 'bg-gray-100 text-gray-800 ml-3'}"
                            data-message-id="${message.id}"
                        >
                            ${message.envoi_de_photo ? `<img src="${message.envoi_de_photo}" alt="Image du message" class="w-full rounded-lg mb-2">` : ''}
                            ${message.body ? `<p>${message.body}</p>` : ''}
                            ${!isSelf ? `<p class="text-xs text-gray-500 mt-2 text-right">${message.user_name}</p>` : ''}
                        </div>
                    </div>
                </div>
            `;
            messagesContainer.insertAdjacentHTML('beforeend', bubbleHtml);
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
        
        function displayError(message) {
            validationErrors.textContent = message;
            validationErrors.classList.remove('hidden');
        }

        imageUpload.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.add('hidden');
                previewImage.src = '#';
            }
        });
        
        removeImageButton.addEventListener('click', function() {
            imageUpload.value = null;
            imagePreview.classList.add('hidden');
            previewImage.src = '#';
        });

        messageForm.addEventListener('submit', async function(event) {
            event.preventDefault();
            validationErrors.classList.add('hidden'); // Cacher les erreurs précédentes

            const bodyValue = messageBody.value.trim();
            const imageFile = imageUpload.files[0];

            if (!bodyValue && !imageFile) {
                displayError('Le message ne peut pas être vide.');
                return;
            }

            sendButton.classList.add('hidden');
            loadingIndicator.classList.remove('hidden');

            const formData = new FormData();
            formData.append('body', bodyValue);
            if (imageFile) {
                formData.append('image', imageFile);
            }

            try {
                const response = await fetch(messageForm.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                });
                
                if (!response.ok) {
                    const errorData = await response.json().catch(() => null);
                    if (errorData && errorData.errors) {
                        const errorMessages = Object.values(errorData.errors).flat();
                        displayError(errorMessages.join(' '));
                    } else if (errorData && errorData.error) {
                        displayError(errorData.error);
                    } else {
                        displayError(`Erreur du serveur: ${response.status} ${response.statusText || ''}`);
                    }
                } else {
                    const data = await response.json();
                    if (data.success) {
                        appendMessage(data);
                        messageForm.reset();
                        imagePreview.classList.add('hidden');
                        previewImage.src = '#';
                    } else {
                        displayError(data.error || 'Une erreur est survenue lors de l\'envoi du message.');
                    }
                }
            } catch (error) {
                console.error('Erreur réseau ou JavaScript:', error);
                displayError('Une erreur est survenue. Veuillez vérifier votre connexion et la console du navigateur.');
            } finally {
                sendButton.classList.remove('hidden');
                loadingIndicator.classList.add('hidden');
            }
        });
        
        // --- Code JavaScript pour les menus contextuels et les modales ---
        const messageContextMenu = document.getElementById('message-context-menu');
        const deleteMessageLink = document.getElementById('delete-message-link');
        const editMessageLink = document.getElementById('edit-message-link');
        const deleteMessageModal = document.getElementById('delete-message-confirmation-modal');
        const confirmDeleteMessageButton = document.getElementById('confirm-delete-message');
        const cancelDeleteMessageButton = document.getElementById('cancel-delete-message');
        const editMessageModal = document.getElementById('edit-message-modal');
        const editMessageBody = document.getElementById('edit-message-body');
        const confirmEditButton = document.getElementById('confirm-edit');
        const cancelEditButton = document.getElementById('cancel-edit');
        
        let messageIdForAction = null;

        const conversationsContainer = document.getElementById('conversations-container');
        const conversationContextMenu = document.getElementById('conversation-context-menu');
        const deleteConversationLink = document.getElementById('delete-conversation-link');
        const deleteConversationModal = document.getElementById('delete-conversation-confirmation-modal');
        const confirmDeleteConversationButton = document.getElementById('confirm-delete-conversation');
        const cancelDeleteConversationButton = document.getElementById('cancel-delete-conversation');
        
        let conversationIdForAction = null;


        messagesContainer.addEventListener('contextmenu', function(e) {
            const messageBubble = e.target.closest('.message-bubble');

            if (messageBubble && messageBubble.classList.contains('bg-blue-500')) {
                e.preventDefault();
                messageIdForAction = messageBubble.dataset.messageId;
                messageContextMenu.style.top = `${e.clientY}px`;
                messageContextMenu.style.left = `${e.clientX}px`;
                messageContextMenu.classList.remove('hidden');
            }
        });

        deleteMessageLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (messageIdForAction) {
                messageContextMenu.classList.add('hidden');
                deleteMessageModal.classList.remove('hidden');
            }
        });

        editMessageLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (messageIdForAction) {
                const messageBubble = document.querySelector(`.message-bubble[data-message-id="${messageIdForAction}"]`);
                if (messageBubble) {
                    editMessageBody.value = messageBubble.querySelector('p').textContent;
                }

                messageContextMenu.classList.add('hidden');
                editMessageModal.classList.remove('hidden');
            }
        });

        confirmEditButton.addEventListener('click', function() {
            if (!csrfToken) {
                console.error('Erreur: Le token CSRF est manquant.');
                alert('Erreur de sécurité : Le token CSRF est manquant.');
                editMessageModal.classList.add('hidden');
                return;
            }

            const newBody = editMessageBody.value;
            if (messageIdForAction && newBody.trim() !== '') {
                 const formData = new FormData();
                 formData.append('_method', 'PUT');
                 formData.append('body', newBody);
                 
                fetch(`/messages/${messageIdForAction}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                        return response.json();
                    } else {
                        return response.json().then(errorData => {
                            throw new Error(errorData.error || 'La modification a échoué. Statut : ' + response.status);
                        });
                    }
                })
                .then(data => {
                    if (data.success) {
                        const messageBubble = document.querySelector(`.message-bubble[data-message-id="${messageIdForAction}"]`);
                        if (messageBubble) {
                            messageBubble.querySelector('p').textContent = newBody;
                        }
                    } else {
                        console.error('Erreur du serveur:', data.message);
                        alert('Une erreur est survenue lors de la modification du message: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue lors de la modification du message.'); 
                })
                .finally(() => {
                    editMessageModal.classList.add('hidden');
                    messageIdForAction = null;
                });
            }
        });
        
        confirmDeleteMessageButton.addEventListener('click', function() {
            if (!csrfToken) {
                console.error('Erreur: Le token CSRF est manquant.');
                alert('Erreur de sécurité : Le token CSRF est manquant.');
                deleteMessageModal.classList.add('hidden');
                return;
            }

            if (messageIdForAction) {
                const formData = new FormData();
                formData.append('_method', 'DELETE');

                fetch(`/messages/${messageIdForAction}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                         return response.json();
                    } else {
                         return response.json().then(errorData => {
                            throw new Error(errorData.error || 'La suppression a échoué. Statut : ' + response.status);
                        });
                    }
                })
                .then(data => {
                    if (data.success) {
                        const messageBubble = document.querySelector(`.message-bubble[data-message-id="${messageIdForAction}"]`);
                        if (messageBubble) {
                            messageBubble.closest('.flex').remove();
                        }
                    } else {
                        console.error('Erreur du serveur:', data.message);
                        alert('Une erreur est survenue lors de la suppression du message: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur est survenue lors de la suppression du message.');
                })
                .finally(() => {
                    deleteMessageModal.classList.add('hidden');
                    messageIdForAction = null;
                });
            }
        });
        
        cancelDeleteMessageButton.addEventListener('click', function() {
            deleteMessageModal.classList.add('hidden');
            messageIdForAction = null;
        });

        cancelEditButton.addEventListener('click', function() {
            editMessageModal.classList.add('hidden');
            messageIdForAction = null;
        });
        
        conversationsContainer.addEventListener('contextmenu', function(e) {
            const conversationLink = e.target.closest('.conversation-link');
            if (conversationLink) {
                e.preventDefault();
                
                conversationIdForAction = conversationLink.dataset.conversationId;
                
                conversationContextMenu.style.top = `${e.clientY}px`;
                conversationContextMenu.style.left = `${e.clientX}px`;
                conversationContextMenu.classList.remove('hidden');
            }
        });
        
        deleteConversationLink.addEventListener('click', function(e) {
            e.preventDefault();
            if (conversationIdForAction) {
                conversationContextMenu.classList.add('hidden');
                deleteConversationModal.classList.remove('hidden');
            }
        });
        
        confirmDeleteConversationButton.addEventListener('click', function() {
            if (!csrfToken) {
                console.error('Erreur: Le token CSRF est manquant.');
                alert('Erreur de sécurité : Le token CSRF est manquant.');
                deleteConversationModal.classList.add('hidden');
                return;
            }
            
            if (conversationIdForAction) {
                const formData = new FormData();
                formData.append('_method', 'DELETE');

                fetch(`/conversations/${conversationIdForAction}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                })
                .then(response => {
                    if (response.ok) {
                        window.location.href = "{{ route('conversations.index') }}";
                    } else {
                        console.error('La suppression de la conversation a échoué. Statut:', response.status);
                        alert('Une erreur est survenue lors de la suppression de la conversation.');
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Une erreur de réseau est survenue.');
                })
                .finally(() => {
                    deleteConversationModal.classList.add('hidden');
                    conversationIdForAction = null;
                });
            }
        });
        
        cancelDeleteConversationButton.addEventListener('click', function() {
            deleteConversationModal.classList.add('hidden');
            conversationIdForAction = null;
        });

        document.addEventListener('click', function(e) {
            if (!messageContextMenu.contains(e.target)) {
                messageContextMenu.classList.add('hidden');
            }
            if (!conversationContextMenu.contains(e.target)) {
                conversationContextMenu.classList.add('hidden');
            }
        });
        
        deleteMessageModal.addEventListener('click', function(e) {
             if (e.target === deleteMessageModal) {
                deleteMessageModal.classList.add('hidden');
                messageIdForAction = null;
            }
        });
        
        editMessageModal.addEventListener('click', function(e) {
             if (e.target === editMessageModal) {
                editMessageModal.classList.add('hidden');
                messageIdForAction = null;
            }
        });
        
        deleteConversationModal.addEventListener('click', function(e) {
             if (e.target === deleteConversationModal) {
                deleteConversationModal.classList.add('hidden');
                conversationIdForAction = null;
            }
        });
    });
</script>
@endsection

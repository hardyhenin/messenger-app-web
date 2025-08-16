<?php

use App\Http\Controllers\ConversationController;
use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Routes pour l'authentification
Route::middleware('guest')->group(function () {
    Route::get('/login-special', [CustomAuthController::class, 'showLoginForm'])->name('login.special');
    Route::post('/login-special', [CustomAuthController::class, 'login']);
    Route::get('/register-special', [CustomAuthController::class, 'showRegistrationForm'])->name('register.special');
    Route::post('/register-special', [CustomAuthController::class, 'register']);
});

Route::post('/logout', [CustomAuthController::class, 'logout'])->name('logout');


// --- Routes protégées par l'authentification ---
Route::middleware('auth')->group(function () {
    // Routes de conversation
    Route::get('/conversations', [ConversationController::class, 'index'])->name('conversations.index');
    Route::get('/conversations/create', [ConversationController::class, 'create'])->name('conversations.create');
    Route::post('/conversations', [ConversationController::class, 'store'])->name('conversations.store');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])->name('conversations.show');
    
    // Routes pour la création et l'envoi de messages de groupe
    Route::get('/conversations/group', [ConversationController::class, 'createGroupMessage'])->name('conversations.create_group');
    Route::post('/conversations/group', [ConversationController::class, 'sendGroupMessage'])->name('conversations.send_group');
    
    // Ajoutez ces deux routes de suppression
    Route::delete('/conversations/{conversation}', [ConversationController::class, 'destroy'])->name('conversations.destroy');
    Route::delete('/messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');
    
    // Routes pour les messages
    Route::post('/conversations/{conversation}/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/conversations/{conversation}/messages/updates', [MessageController::class, 'updates'])->name('messages.updates');
    
    // Nouvelle route pour la modification de message (ajoutez cette ligne)
    Route::put('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    
    // Routes de profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Route par défaut
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('conversations.index');
    }
    return redirect()->route('login.special');
});

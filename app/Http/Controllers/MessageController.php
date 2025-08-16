<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class MessageController extends Controller
{
    /**
     * Enregistre un nouveau message.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Conversation  $conversation
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request, Conversation $conversation)
    {
        try {
            // Validation des données
            $validatedData = $request->validate([
                'body' => 'nullable|string',
                'image' => 'nullable|image|max:2048', // Validation de l'image (max 2 Mo)
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors' => $e->errors()
            ], 422);
        }

        // Si ni le corps ni l'image ne sont fournis, on renvoie une erreur
        if (empty($validatedData['body']) && empty($request->file('image'))) {
            return response()->json(['error' => 'Le message ne peut pas être vide.'], 422);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            // Stocke l'image dans le dossier 'public/images'
            $imagePath = $request->file('image')->store('images', 'public');
        }

        $message = $conversation->messages()->create([
            'user_id' => Auth::id(),
            'body' => $validatedData['body'] ?? null,
            'envoi_de_photo' => $imagePath,
        ]);

        // Réponse JSON avec avatar fixe
        $responseData = [
            'id' => $message->id,
            'user_id' => $message->user_id,
            'body' => $message->body,
            'envoi_de_photo' => $message->envoi_de_photo ? Storage::url($message->envoi_de_photo) : null,
            'user_avatar' => asset('images/user.png'), 
            'user_name' => Auth::user()->name,
            'success' => true,
        ];

        return response()->json($responseData, 201);
    }

    /**
     * Supprime le message spécifié.
     *
     * @param  \App\Models\Message  $message
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Message $message)
    {
        if (auth()->user()->id !== $message->user_id) {
            return response()->json(['error' => 'Unauthorized action.'], 403);
        }

        try {
            if ($message->envoi_de_photo) {
                Storage::disk('public')->delete($message->envoi_de_photo);
            }
            $message->delete();
            return response()->json(['success' => 'Message deleted successfully'], 200);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete message.'], 500);
        }
    }

    /**
     * Met à jour le message spécifié.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Message  $message
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, Message $message)
    {
        if ($message->user_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $request->validate(['body' => 'required|string']);

        $message->body = $request->input('body');
        $message->save();

        return response()->json(['success' => true, 'message' => $message], 200);
    }
}

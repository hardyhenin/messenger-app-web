<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ConversationController extends Controller
{
    public function index()
    {
        $conversations = Auth::user()->conversations()->with(['participants', 'messages'])->get();
        return view('conversations.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $this->authorize('participate', $conversation);
        $conversations = Auth::user()->conversations()->with(['participants', 'messages'])->get();
        $messages = $conversation->messages()->with('user')->get();
        return view('conversations.show', compact('conversation', 'messages', 'conversations'));
    }

    public function create()
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('conversations.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'is_group' => 'required|boolean',
            'group_name' => 'nullable|string|max:255',
            'recipient_id' => 'required_if:is_group,false|exists:users,id',
            'recipients' => 'required_if:is_group,true|array|min:2',
            'recipients.*' => 'exists:users,id',
        ]);
        
        // Logique de création de conversation de groupe
        if ($validated['is_group']) {
            $conversation = Conversation::create([
                'name' => $validated['group_name'],
                'is_group' => true
            ]);

            $recipients = $validated['recipients'];
            $recipients[] = Auth::id(); // Ajout de l'utilisateur actuel
            $conversation->participants()->attach($recipients);
        } else {
            // Logique de création de conversation individuelle
            $user = Auth::user();
            $recipient = User::find($validated['recipient_id']);

            $conversation = $user->conversations()
                ->whereHas('participants', function ($query) use ($recipient) {
                    $query->where('user_id', $recipient->id);
                })
                ->has('participants', '=', 2)
                ->first();

            if (!$conversation) {
                $conversation = Conversation::create(['is_group' => false]);
                $conversation->participants()->attach([Auth::id(), $recipient->id]);
            }
        }
        
        return redirect()->route('conversations.show', $conversation);
    }
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Conversation  $conversation
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Conversation $conversation)
    {
        // On s'assure que l'utilisateur est un participant de la conversation
        if (!$conversation->participants->contains(Auth::id())) {
            abort(403);
        }

        // Supprimer tous les messages de la conversation
        $conversation->messages()->delete();

        // Détacher les participants
        $conversation->participants()->detach();

        // Supprimer la conversation
        $conversation->delete();

        return redirect()->route('conversations.index')->with('success', 'La conversation a été supprimée.');
    }
}

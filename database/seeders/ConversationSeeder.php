<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();

        // Créer une conversation de groupe avec tous les utilisateurs
        if ($users->count() > 1) {
            $groupConversation = Conversation::create([
                'name' => 'Groupe de discussion'
            ]);
            $groupConversation->participants()->attach($users->pluck('id'));
        }

        // Vous pouvez garder les conversations privées si vous le souhaitez
        if ($users->count() >= 2) {
            // Créer une conversation entre John Doe et Jane Smith
            $conversation1 = Conversation::create();
            $conversation1->participants()->attach([$users[0]->id, $users[1]->id]);
            $conversation1->messages()->create([
                'user_id' => $users[0]->id,
                'body' => 'Salut Jane !',
            ]);

            // Créer une conversation entre Robert Johnson et Emily White
            $conversation2 = Conversation::create();
            $conversation2->participants()->attach([$users[2]->id, $users[3]->id]);
            $conversation2->messages()->create([
                'user_id' => $users[2]->id,
                'body' => 'Bonjour Emily !',
            ]);
            
            // Créer une conversation entre Michael Brown et John Doe
            $conversation3 = Conversation::create();
            $conversation3->participants()->attach([$users[4]->id, $users[0]->id]);
            $conversation3->messages()->create([
                'user_id' => $users[4]->id,
                'body' => 'Hey John, comment ça va ?',
            ]);
        }
    }
}
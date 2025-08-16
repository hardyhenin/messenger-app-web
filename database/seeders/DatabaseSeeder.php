<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class, // D'abord les utilisateurs...
            ConversationSeeder::class, // ...puis les conversations
        ]);
    }
}
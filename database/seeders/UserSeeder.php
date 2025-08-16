<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver les contraintes de clé étrangère pour pouvoir vider la table
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        // Création des utilisateurs
        User::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Robert Johnson',
            'email' => 'robert.johnson@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Emily White',
            'email' => 'emily.white@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Michael Brown',
            'email' => 'michael.brown@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'test@test.com',
            'email' => 'test@test.com',
            'password' => Hash::make('password'),
        ]);
    }
}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-sm bg-white p-8 rounded-lg shadow-md">
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/messenger-logo.png') }}" alt="Messenger Logo" class="h-12 w-auto">
        </div>

        <h2 class="text-2xl font-bold text-center text-gray-700 mb-6">Connexion</h2>
        
        <form method="POST" action="{{ route('login.special') }}">
            @csrf
            
            <div class="mb-4">
                <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Adresse E-mail</label>
                <input type="email" name="email" id="email" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
            </div>
            
            <div class="mb-6">
                <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Mot de passe</label>
                <input type="password" name="password" id="password" class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" required>
            </div>
            
            <div class="flex items-center justify-between mb-6">
                <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                    Se connecter
                </button>
            </div>
            
            <p class="text-center text-sm text-gray-600">
                <a href="{{ route('register.special') }}" class="text-blue-500 hover:underline">Créer un compte ?</a>
            </p>
        </form>
    </div>
</body>
</html>
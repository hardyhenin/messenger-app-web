<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('images/messenger-logo.png') }}" type="image/png">

    <title>Messenger</title>
    @vite('resources/css/app.css')
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Barre de navigation -->
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <a href="{{ url('/') }}" class="flex-shrink-0 flex items-center">
                            <img class="block h-8 w-auto" src="{{ asset('images/messenger-logo.png') }}" alt="Messenger Logo">
                            <span class="ml-2 text-xl font-semibold text-gray-800">Messenger</span>
                        </a>
                    </div>

                    <div class="hidden sm:ml-6 sm:flex sm:items-center space-x-3">
                        <!-- Avatar utilisateur -->
                        <img src="{{ asset('images/user.png') }}" alt="Avatar" class="w-8 h-8 rounded-full">
                        
                        <!-- Nom de l'utilisateur -->
                        <span class="text-sm font-medium text-gray-700">{{ Auth::user()->name }}</span>

                        <!-- Formulaire de déconnexion avec l'icône -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="p-2 text-white bg-red-500 rounded-full hover:bg-red-600">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Contenu de la page -->
        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>

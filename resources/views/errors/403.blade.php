<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accès refusé – Gestion des heures</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
            min-height: 100vh;
        }

        .error-card {
            background: rgba(239, 68, 68, 0.08);
            border: 1px solid rgba(239, 68, 68, 0.2);
            backdrop-filter: blur(10px);
        }

        .pulse-ring {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.7;
                transform: scale(1.05);
            }
        }
    </style>
</head>

<body class="gradient-bg flex items-center justify-center p-4">
    <div class="error-card rounded-3xl p-10 max-w-md w-full text-center">
        {{-- Icône --}}
        <div class="w-24 h-24 rounded-full bg-red-500/20 flex items-center justify-center mx-auto mb-6 pulse-ring">
            <svg class="w-12 h-12 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
            </svg>
        </div>

        {{-- Code d'erreur --}}
        <p class="text-red-400 font-bold text-6xl mb-3">403</p>
        <h1 class="text-white text-xl font-bold mb-2">Accès non autorisé</h1>
        <p class="text-gray-400 text-sm mb-8">
            Vous n'avez pas les permissions nécessaires pour accéder à cette ressource.
            Contactez votre administrateur si vous pensez qu'il s'agit d'une erreur.
        </p>

        {{-- Info utilisateur --}}
        @auth
            <div class="bg-white/5 rounded-xl p-3 mb-6 text-left">
                <p class="text-gray-300 text-xs">
                    Connecté en tant que :
                    <span class="text-white font-medium">{{ auth()->user()->full_name }}</span>
                    <span class="ml-1 text-gray-500">({{ auth()->user()->role_label }})</span>
                </p>
            </div>
        @endauth

        {{-- Actions --}}
        <div class="flex gap-3 justify-center">
            <a href="{{ url()->previous() }}"
                class="px-5 py-2.5 rounded-xl bg-white/10 text-white text-sm font-medium hover:bg-white/15 transition-all">
                ← Retour
            </a>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-red-500/20 text-red-300 text-sm font-medium hover:bg-red-500/30 transition-all border border-red-500/30">
                        Se déconnecter
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="px-5 py-2.5 rounded-xl bg-blue-500/20 text-blue-300 text-sm font-medium hover:bg-blue-500/30 transition-all border border-blue-500/30">
                    Se connecter
                </a>
            @endauth
        </div>

        <p class="mt-8 text-gray-600 text-xs">Gestion des heures – UVCI</p>
    </div>
</body>

</html>
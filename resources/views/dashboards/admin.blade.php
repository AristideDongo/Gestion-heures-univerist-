<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin – Gestion des heures</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #0f172a;
            color: white;
        }

        .sidebar {
            background: rgba(255, 255, 255, 0.05);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        .nav-item {
            transition: all 0.2s ease;
            border-radius: 0.75rem;
        }

        .nav-item:hover {
            background: rgba(59, 130, 246, 0.15);
        }

        .nav-item.active {
            background: rgba(59, 130, 246, 0.25);
            color: #60a5fa;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1rem;
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            background: rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        .sidebar { 
            position: fixed; 
            top: 0; 
            left: 0; 
            bottom: 0; 
            width: 16rem; 
            z-index: 50;
            overflow-y: auto;
        }
        main { margin-left: 16rem; }
    </style>
</head>

<body class="bg-[#0f172a] text-white min-h-screen">
    @include('shared.partials._globals')

    {{-- Sidebar --}}
    <aside class="sidebar flex flex-col p-4">
        {{-- Logo --}}
        <div class="flex items-center gap-3 mb-8 px-2">
            <div class="brand-logo w-12 h-12 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                </svg>
            </div>
            <div>
                <p class="font-bold text-white text-sm">Gestion des heures</p>
                <p class="text-xs text-gray-400">Administration</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Tableau de bord
            </a>
            <a href="{{ route('admin.teachers.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Enseignants
            </a>
            <a href="{{ route('admin.courses.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Cours
            </a>
            <a href="{{ route('admin.activities.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Activités
            </a>
            <a href="{{ route('admin.settings.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                </svg>
                Paramétrage
            </a>
        </nav>

        {{-- Profil utilisateur --}}
        <div class="border-t border-white/10 pt-4 mt-4">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-blue-600 flex items-center justify-center text-white text-sm font-bold">
                    {{ auth()->user()->initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->full_name }}</p>
                    <p class="text-xs text-blue-400">{{ auth()->user()->role_label }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- Contenu principal --}}
    <main class="p-8">
        {{-- En-tête --}}
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-white">Tableau de bord</h1>
                <p class="text-gray-400 mt-1">Bienvenue, {{ auth()->user()->full_name }} 👋</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="window.location.reload()" title="Actualiser" class="bg-white/10 hover:bg-white/20 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Actualiser
                </button>
                <a href="{{ route('admin.settings.index') }}" class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    </svg>
                    Paramétrage
                </a>
            </div>

            @if (session('success'))
                <div class="mt-4 p-3 rounded-xl bg-green-500/20 border border-green-500/30 text-green-300 text-sm">
                    {{ session('success') }}
                </div>
            @endif
        </div>

        {{-- Cartes statistiques --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Enseignants</h3>
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">{{ $stats['teachers_count'] }}</h2>
                    <p class="text-xs text-gray-500 mt-1">Total inscrits</p>
                </div>
            </div>

            <div class="card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Cours</h3>
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">{{ $stats['courses_count'] }}</h2>
                    <p class="text-xs text-gray-500 mt-1">Syllabus configurés</p>
                </div>
            </div>

            <div class="card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Activités Validées</h3>
                    <div class="w-10 h-10 rounded-full bg-purple-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">{{ $stats['activities_validated_count'] }}</h2>
                    <p class="text-xs text-gray-500 mt-1">Prêtes au paiement</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            {{-- Graphique Répartition des Enseignants --}}
            <div class="card p-6">
                <h3 class="text-white font-semibold mb-4">Répartition des Enseignants par Grade</h3>
                <div class="relative h-64 w-full">
                    <canvas id="gradeChart"></canvas>
                </div>
            </div>

            {{-- Dernières Connexions --}}
            <div class="card p-6">
                <h3 class="text-white font-semibold mb-4">Dernières connexions</h3>
                @if($recentLogins->isEmpty())
                    <p class="text-gray-500 text-sm">Aucune donnée récente.</p>
                @else
                    <ul class="space-y-4">
                        @foreach($recentLogins as $login)
                            <li class="flex items-center justify-between p-3 rounded-lg bg-white/5 border border-white/5">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-xs">
                                        {{ $login->user->initials ?? '?' }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-white">{{ $login->user->full_name ?? 'Inconnu' }}</p>
                                        <p class="text-xs text-gray-400">{{ $login->user->role_label ?? '' }}</p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-300">{{ $login->created_at->diffForHumans() }}</p>
                                    <p class="text-[10px] text-gray-500">{{ $login->ip_address }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('gradeChart').getContext('2d');
            const data = @json($teachersByGrade ?? []);
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        data: Object.values(data),
                        backgroundColor: [
                            '#3b82f6', // blue-500
                            '#8b5cf6', // violet-500
                            '#10b981', // emerald-500
                        ],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#9ca3af',
                                padding: 20
                            }
                        }
                    },
                    cutout: '75%'
                }
            });
        });
    </script>
</body>

</html>
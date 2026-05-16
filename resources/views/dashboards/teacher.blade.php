<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace – Gestion des heures</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: #0f172a; color: white; }
        .sidebar { background: rgba(255,255,255,0.05); border-right: 1px solid rgba(255,255,255,0.08); }
        .nav-item { transition: all 0.2s ease; border-radius: 0.75rem; }
        .nav-item:hover { background: rgba(16,185,129,0.15); }
        .nav-item.active { background: rgba(16,185,129,0.25); color: #34d399; }
        .stat-card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 1rem;
            transition: all 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-4px); background: rgba(255,255,255,0.08); }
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
    <aside class="sidebar flex flex-col p-4">
        <div class="flex items-center gap-3 mb-8 px-2">
            <div class="brand-logo w-12 h-12 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-white text-sm">Gestion des heures</p>
                <p class="text-xs text-emerald-400">Mon Espace</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a href="{{ route('teacher.dashboard') }}"
               class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Mon tableau de bord
            </a>
            <a href="{{ route('teacher.activities.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Mes activités
            </a>
            <a href="#volume" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Mon volume horaire
            </a>
            <a href="{{ route('teacher.recap.download') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Télécharger récapitulatif
            </a>
        </nav>
        <div class="border-t border-white/10 pt-4 mt-4">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-emerald-600 flex items-center justify-center text-white text-sm font-bold">
                    {{ auth()->user()->initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->full_name }}</p>
                    <p class="text-xs text-emerald-400">{{ auth()->user()->role_label }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>
    <main class="p-8">
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-white">Mon Espace Enseignant</h1>
                <p class="text-gray-400 mt-1">Bienvenue, {{ $user->full_name }} 👋</p>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="window.location.reload()" title="Actualiser" class="bg-white/10 hover:bg-white/20 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Actualiser
                </button>
                <a href="{{ route('teacher.recap.download') }}" class="btn-primary flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Récapitulatif (PDF)
                </a>
            </div>
        </div>
        @if (session('success'))
            <div class="mb-6 p-3 rounded-xl bg-green-500/20 border border-green-500/30 text-green-300 text-sm">{{ session('success') }}</div>
        @endif

        {{-- Cartes de Statistiques --}}
        <div id="volume" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="stat-card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Heures Validées</h3>
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">{{ $user->total_validated_hours }} <span class="text-lg text-gray-500 font-normal">h</span></h2>
                    <p class="text-xs text-gray-500 mt-1">Total des activités validées</p>
                </div>
            </div>

            <div class="stat-card p-6 flex flex-col justify-between {{ $user->complimentary_hours > 0 ? 'ring-1 ring-yellow-500/50 bg-yellow-500/5' : '' }}">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Heures Complémentaires</h3>
                    <div class="w-10 h-10 rounded-full {{ $user->complimentary_hours > 0 ? 'bg-yellow-500/20' : 'bg-gray-500/20' }} flex items-center justify-center">
                        <svg class="w-5 h-5 {{ $user->complimentary_hours > 0 ? 'text-yellow-400' : 'text-gray-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold {{ $user->complimentary_hours > 0 ? 'text-yellow-400' : 'text-gray-400' }}">{{ $user->complimentary_hours }} <span class="text-lg text-gray-500 font-normal">h</span></h2>
                    <p class="text-xs text-gray-500 mt-1">Dépassement du seuil ({{ $threshold }}h)</p>
                </div>
            </div>

            <div class="stat-card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Activités en Brouillon</h3>
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">{{ $activities->where('status', 'draft')->count() }}</h2>
                    <p class="text-xs text-gray-500 mt-1">En attente de validation</p>
                </div>
            </div>
        </div>

        {{-- Tableau des activités --}}
        <div class="stat-card p-6">
            <h2 class="text-white font-semibold mb-6">Mon historique d'activités</h2>
            
            @if ($activities->isEmpty())
                <div class="py-10 text-center text-gray-500">
                    <p>Aucune activité enregistrée à ce jour.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10">Cours / Séquence</th>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10">Ressource</th>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10 text-right">Volume</th>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10 text-center">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($activities as $activity)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="py-3 px-4">
                                        <p class="text-sm font-medium text-white">{{ $activity->resource->sequence->course->title }}</p>
                                        <p class="text-xs text-gray-500">{{ $activity->resource->sequence->title }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="text-sm text-gray-300 capitalize">{{ $activity->resource->type }}</span>
                                        @if($activity->resource->is_update)
                                            <span class="text-[10px] bg-yellow-500/20 text-yellow-400 px-1.5 py-0.5 rounded ml-2">MàJ</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <span class="text-sm font-bold {{ $activity->status === 'validated' ? 'text-emerald-400' : 'text-gray-400' }}">{{ $activity->hours }} h</span>
                                    </td>
                                    <td class="py-3 px-4 text-center">
                                        @if($activity->status === 'validated')
                                            <span class="inline-flex bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 px-2 py-0.5 rounded-full text-xs font-semibold">Validé</span>
                                        @else
                                            <span class="inline-flex bg-gray-500/20 text-gray-400 border border-gray-500/30 px-2 py-0.5 rounded-full text-xs font-medium">Brouillon</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>
</body>
</html>

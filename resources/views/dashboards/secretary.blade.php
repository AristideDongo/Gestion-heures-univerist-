<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard {{ auth()->user()->role_label }} – Gestion des heures</title>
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
            background: rgba(139, 92, 246, 0.15);
        }

        .nav-item.active {
            background: rgba(139, 92, 246, 0.25);
            color: #a78bfa;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1rem;
        }

        .btn-primary {
            background: #6366f1;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.875rem;
        }

        .btn-gray {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 0.375rem;
        }

        .btn-green {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border-radius: 0.375rem;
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
    <aside class="sidebar flex flex-col p-4">
        <div class="flex items-center gap-3 mb-8 px-2">
            <div class="brand-logo w-12 h-12 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                </svg>
            </div>
            <div>
                <p class="font-bold text-white text-sm">Gestion des heures</p>
                <p class="text-xs text-purple-400">{{ auth()->user()->role_label }}</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a href="{{ route('secretary.dashboard') }}"
                class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                Tableau de bord
            </a>
            <a href="{{ route('secretary.teachers.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z" />
                </svg>
                Enseignants
            </a>
            <a href="{{ route('secretary.courses.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Cours
            </a>
            <a href="{{ route('secretary.activities.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Activités
            </a>
        </nav>
        <div class="border-t border-white/10 pt-4 mt-4">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-indigo-600 flex items-center justify-center text-white text-sm font-bold">
                    {{ auth()->user()->initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->full_name }}</p>
                    <p class="text-xs text-purple-400">{{ auth()->user()->role_label }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>
    <main class="p-8">
        <div class="mb-8 flex justify-between items-end">
            <div>
                <h1 class="text-2xl font-bold text-white">Espace Secrétaire</h1>
                <p class="text-gray-400 mt-1">Bienvenue, {{ auth()->user()->full_name }} 👋</p>
            </div>
            <button onclick="window.location.reload()" title="Actualiser" class="bg-white/10 hover:bg-white/20 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Actualiser
            </button>
        </div>

        @if (session('success'))
            <div class="mb-6 p-3 rounded-xl bg-green-500/20 border border-green-500/30 text-green-300 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Cartes statistiques --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Heures à Payer (Validées)</h3>
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-emerald-400">{{ number_format($stats['hours_to_pay'], 1) }} <span class="text-lg font-normal">h</span></h2>
                    <p class="text-xs text-gray-500 mt-1">Toutes activités confondues</p>
                </div>
            </div>

            <div class="card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Heures Complémentaires</h3>
                    <div class="w-10 h-10 rounded-full bg-yellow-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-yellow-400">{{ number_format($stats['total_complimentary_hours'], 1) }} <span class="text-lg font-normal">h</span></h2>
                    <p class="text-xs text-gray-500 mt-1">Dépassement du seuil ({{ $threshold }}h)</p>
                </div>
            </div>

            <div class="card p-6 flex flex-col justify-between">
                <div class="flex justify-between items-start mb-4">
                    <h3 class="text-gray-400 font-medium">Volume Global</h3>
                    <div class="w-10 h-10 rounded-full bg-blue-500/20 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                    </div>
                </div>
                <div>
                    <h2 class="text-3xl font-bold text-white">{{ number_format($stats['total_validated_hours'], 1) }} <span class="text-lg font-normal">h</span></h2>
                    <p class="text-xs text-gray-500 mt-1">Cumul total validé</p>
                </div>
            </div>
        </div>

        {{-- Section Préparation des états de paiement --}}
        <div class="card p-6 mb-8 border-l-4 border-indigo-500">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-white font-semibold text-lg">Préparation des états de paiement</h3>
                    <p class="text-sm text-gray-400 mt-1">Générez l'état global consolidé de toutes les heures validées pour la facturation de ce mois.</p>
                </div>
                <a href="{{ route('secretary.export-global', ['type' => 'excel']) }}" class="btn-primary flex items-center gap-2 whitespace-nowrap bg-indigo-600 hover:bg-indigo-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Générer État Global de Paiement (Excel)
                </a>
            </div>
        </div>

        {{-- Section Liste des enseignants pour Export --}}
        <div class="card p-6">
            <h3 class="text-white font-semibold mb-6">Récapitulatif par Enseignant</h3>
            @if($teachers->isEmpty())
                <p class="text-center text-gray-500 py-4">Aucun enseignant trouvé.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10">Enseignant</th>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10">Heures Validées</th>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10">Heures Compl.</th>
                                <th class="py-3 px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider border-b border-white/10 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($teachers as $teacher)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="py-3 px-4">
                                        <p class="text-sm font-medium text-white">{{ $teacher->full_name }}</p>
                                        <p class="text-xs text-gray-500">{{ $teacher->grade }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="text-sm font-bold text-emerald-400">{{ number_format($teacher->total_validated_hours, 1) }} h</span>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($teacher->complimentary_hours > 0)
                                            <span class="text-sm font-bold text-yellow-400">{{ number_format($teacher->complimentary_hours, 1) }} h</span>
                                        @else
                                            <span class="text-sm text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-4 text-right">
                                        <div class="flex justify-end gap-2">
                                            <a href="{{ route('secretary.teachers.export-pdf', $teacher->id) }}" class="btn-gray py-1.5 px-3 text-xs flex items-center gap-1 hover:bg-white/20" title="Télécharger PDF">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                                PDF
                                            </a>
                                            <a href="{{ route('secretary.teachers.export-excel', $teacher->id) }}" class="btn-green py-1.5 px-3 text-xs flex items-center gap-1 hover:bg-emerald-500/30" title="Télécharger Excel">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                Excel
                                            </a>
                                        </div>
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
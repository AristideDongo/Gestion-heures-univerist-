<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités pédagogiques – Gestion des heures</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #0f172a;
            color: white;
            min-height: 100vh;
        }

        .sidebar {
            background: rgba(255, 255, 255, 0.05);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
            min-height: 100vh;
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

        .card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 1rem;
        }

        .form-input {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.15);
            color: white;
            border-radius: 0.6rem;
            padding: 0.6rem 0.9rem;
            width: 100%;
            font-size: 0.875rem;
            transition: border-color 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            background: rgba(255, 255, 255, 0.10);
        }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: #94a3b8;
            margin-bottom: 0.4rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            padding: 0.55rem 1.2rem;
            border-radius: 0.6rem;
            font-size: 0.85rem;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 0.35rem 0.85rem;
            font-size: 0.78rem;
            border-radius: 0.5rem;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.2s;
        }

        .btn-green {
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
        }

        .btn-green:hover {
            background: rgba(16, 185, 129, 0.35);
        }

        .btn-gray {
            background: rgba(100, 116, 139, 0.2);
            color: #94a3b8;
            border: 1px solid rgba(100, 116, 139, 0.3);
        }

        .btn-gray:hover {
            background: rgba(100, 116, 139, 0.35);
        }

        .btn-red {
            background: rgba(239, 68, 68, 0.15);
            color: #f87171;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }

        .btn-red:hover {
            background: rgba(239, 68, 68, 0.3);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.75rem 1rem;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
        }

        td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 0.875rem;
            color: #cbd5e1;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .alert {
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.15);
            border: 1px solid rgba(16, 185, 129, 0.3);
            color: #34d399;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #f87171;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(4px);
            z-index: 50;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 1.25rem;
            width: 100%;
            max-width: 32rem;
            max-height: 90vh;
            overflow-y: auto;
            padding: 1.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .badge-draft {
            display: inline-flex;
            background: rgba(100, 116, 139, 0.2);
            color: #94a3b8;
            border: 1px solid rgba(100, 116, 139, 0.3);
            padding: 0.15rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.72rem;
        }

        .badge-validated {
            display: inline-flex;
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 0.15rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 600;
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

        main {
            margin-left: 16rem;
        }
    </style>
</head>

@include('shared.partials._globals')

{{-- Sidebar (Dynamic based on role) --}}
@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $isSecretary = $user->isSecretary();
    $isTeacher = $user->isTeacher();

    $prefix = $isTeacher ? 'teacher' : ($isAdmin ? 'admin' : 'secretary');
    $themeColor = $isTeacher ? 'emerald' : ($isAdmin ? 'blue' : 'purple');
    $bgGradient = $isTeacher ? 'from-emerald-500 to-teal-700' : ($isAdmin ? 'from-blue-500 to-blue-700' : 'from-violet-500 to-purple-700');
@endphp

<aside class="sidebar flex flex-col p-4">
    <div class="flex items-center gap-3 mb-8 px-2">
        <div class="brand-logo w-12 h-12 rounded-xl flex items-center justify-center">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
            </svg>
        </div>
        <div>
            <p class="font-bold text-white text-sm">Gestion des heures</p>
            <p class="text-xs text-{{ $themeColor }}-400">{{ auth()->user()->role_label }}</p>
        </div>
    </div>
    <nav class="flex-1 space-y-1">
        <a href="{{ route($prefix . '.dashboard') }}"
            class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            {{ $isTeacher ? 'Mon tableau de bord' : 'Tableau de bord' }}
        </a>

        @if($isTeacher)
            {{-- Activités : 2ème position pour l'enseignant --}}
            <a href="{{ route('teacher.activities.index') }}"
                class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium"
                style="background: rgba(16,185,129,0.25); color: #34d399">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Mes activités
            </a>
            <a href="{{ route('teacher.dashboard') }}#volume"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-emerald-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                Mon volume horaire
            </a>
            <a href="{{ route('teacher.recap.download') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-emerald-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                </svg>
                Télécharger récapitulatif
            </a>
        @else
            <a href="{{ route($prefix . '.teachers.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Enseignants
            </a>
            <a href="{{ route($prefix . '.courses.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Cours
            </a>
            <a href="{{ route($prefix . '.activities.index') }}"
                class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium"
                style="background: rgba({{ $isAdmin ? '59,130,246' : '139,92,246' }}, 0.25); color: {{ $isAdmin ? '#60a5fa' : '#a78bfa' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Activités
            </a>
        @endif

        @if($isAdmin)
            <a href="{{ route('admin.settings.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                </svg>
                Paramétrage
            </a>
        @endif
    </nav>
    <div class="border-t border-white/10 pt-4 mt-4">
        <div class="flex items-center gap-3 px-2 mb-3">
            <div
                class="w-9 h-9 rounded-full bg-gradient-to-br {{ $bgGradient }} flex items-center justify-center text-white text-sm font-bold">
                {{ auth()->user()->initials }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ auth()->user()->full_name }}</p>
                <p class="text-xs text-{{ $themeColor }}-400">{{ auth()->user()->role_label }}</p>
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

{{-- Contenu principal --}}
<main class="p-8 relative" x-data="{
    showCreateModal: false,
    showValidateModal: false,
    showDeleteModal: false,
    validatingActivity: null,
    deletingActivity: null,
    openValidate(activity) {
        this.validatingActivity = activity;
        this.showValidateModal = true;
    },
    openDelete(activity) {
        this.deletingActivity = activity;
        this.showDeleteModal = true;
    }
}">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Activités pédagogiques</h1>
            <p class="text-gray-400 mt-1 text-sm">Affectation et validation des heures des enseignants.</p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.location.reload()" title="Actualiser" class="bg-white/10 hover:bg-white/20 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Actualiser
            </button>
            <button @click="showCreateModal = true" class="btn-primary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Nouvelle Activité
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    {{-- Tableau & Filtres --}}
    <div class="card p-6">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-6">
            <h2 class="text-white font-semibold">Registre des activités</h2>

            {{-- Filtres --}}
            <form action="{{ route($prefix . '.activities.index') }}" method="GET" class="flex flex-wrap gap-2">
                @if(!$isTeacher)
                    <select name="teacher_id" class="form-input py-1.5 w-auto max-w-[200px]">
                        <option value="">Tous les enseignants</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}" {{ request('teacher_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->full_name }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <select name="status" class="form-input py-1.5 w-auto">
                    <option value="">Tous statuts</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Brouillon</option>
                    <option value="validated" {{ request('status') == 'validated' ? 'selected' : '' }}>Validé</option>
                </select>

                <button type="submit" class="btn-gray btn-sm">Filtrer</button>

                @if($teacherId || $status)
                    <a href="{{ route($prefix . '.activities.index') }}"
                        class="btn-gray btn-sm flex items-center">Effacer</a>
                @endif
            </form>
        </div>

        @if ($activities->isEmpty())
            <div class="py-10 text-center text-gray-500">
                <p>Aucune activité enregistrée.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>Enseignant</th>
                            <th>Cours / Séquence</th>
                            <th>Ressource</th>
                            <th>Heures calculées</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($activities as $activity)
                            <tr>
                                <td>
                                    <span class="text-white font-medium">{{ $activity->teacher->full_name }}</span>
                                </td>
                                <td>
                                    <p class="text-gray-300">{{ $activity->resource->sequence->course->title }}</p>
                                    <p class="text-xs text-gray-500">Séquence: {{ $activity->resource->sequence->title }}
                                    </p>
                                </td>
                                <td>
                                    <span class="capitalize text-gray-300">{{ $activity->resource->type }}</span>
                                    @if($activity->resource->is_update)
                                        <span class="text-xs text-yellow-400 ml-1">(MàJ)</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="text-emerald-400 font-bold">{{ $activity->hours }} h</span>
                                </td>
                                <td>
                                    @if($activity->status === 'validated')
                                        <span class="badge-validated">Validé</span>
                                    @else
                                        <span class="badge-draft">Brouillon</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        @if($activity->status === 'draft')
                                            @if(!$isTeacher)
                                                <button @click="openValidate({{ $activity->toJson() }})"
                                                    class="btn-sm btn-green">Valider</button>
                                            @endif
                                            <button @click="openDelete({{ $activity->toJson() }})"
                                                class="btn-sm btn-red">Supprimer</button>
                                        @else
                                            <span class="text-xs text-gray-500 italic">Verrouillé</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $activities->links() }}
            </div>
        @endif
    </div>

    {{-- ════ MODAL CRÉATION ════ --}}
    <div class="modal-overlay" x-show="showCreateModal" style="display: none;" x-transition>
        <div class="modal-content" @click.away="showCreateModal = false">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-white">Affecter une activité</h3>
                <button @click="showCreateModal = false" class="text-gray-400 hover:text-white">&times;</button>
            </div>

            <form action="{{ route($prefix . '.activities.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="form-label">Enseignant <span class="text-red-400">*</span></label>
                    @if(!$isTeacher)
                        <select name="teacher_id" class="form-input" required>
                            <option value="">-- Choisir un enseignant --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->full_name }} ({{ $teacher->grade }})
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div class="form-input bg-gray-800/50 text-gray-400 cursor-not-allowed">
                            {{ $user->full_name }}
                            <input type="hidden" name="teacher_id" value="{{ $user->id }}">
                        </div>
                    @endif
                    @error('teacher_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-6">
                    <label class="form-label">Ressource pédagogique <span class="text-red-400">*</span></label>
                    <select name="resource_id" class="form-input" required>
                        <option value="">-- Choisir une ressource --</option>
                        @foreach($resources as $resource)
                            <option value="{{ $resource->id }}" {{ old('resource_id') == $resource->id ? 'selected' : '' }}>
                                {{ $resource->sequence->course->title }} — {{ $resource->sequence->title }} —
                                {{ ucfirst($resource->type) }} ({{ $resource->hours_calculated }}h)
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">Les heures seront automatiquement attribuées selon la
                        ressource sélectionnée.</p>
                    @error('resource_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showCreateModal = false" class="btn-gray">Annuler</button>
                    <button type="submit" class="btn-primary">Enregistrer en Brouillon</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ════ MODAL VALIDATION ════ --}}
    <div class="modal-overlay" x-show="showValidateModal" style="display: none;" x-transition>
        <div class="modal-content text-center max-w-sm" @click.away="showValidateModal = false">
            <div
                class="w-16 h-16 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-2">Valider l'activité</h3>
            <p class="text-gray-400 text-sm mb-6">
                Êtes-vous sûr de vouloir valider cette activité ? Elle ne pourra plus être modifiée et sera
                comptabilisée dans les heures de l'enseignant.
            </p>

            <form :action="`{{ url('/' . $prefix . '/activities') }}/${validatingActivity?.id}/validate`" method="POST"
                class="flex gap-3 justify-center">
                @csrf @method('PUT')
                <button type="button" @click="showValidateModal = false" class="btn-gray flex-1">Annuler</button>
                <button type="submit" class="btn-green flex-1">Oui, Valider</button>
            </form>
        </div>
    </div>

    {{-- ════ MODAL SUPPRESSION ════ --}}
    <div class="modal-overlay" x-show="showDeleteModal" style="display: none;" x-transition>
        <div class="modal-content text-center max-w-sm" @click.away="showDeleteModal = false">
            <div
                class="w-16 h-16 rounded-full bg-red-500/20 text-red-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-lg font-bold text-white mb-2">Confirmer la suppression</h3>
            <p class="text-gray-400 text-sm mb-6">
                Voulez-vous vraiment supprimer ce brouillon d'activité ?
            </p>

            <form :action="`{{ url('/' . $prefix . '/activities') }}/${deletingActivity?.id}`" method="POST"
                class="flex gap-3 justify-center">
                @csrf @method('DELETE')
                <button type="button" @click="showDeleteModal = false" class="btn-gray flex-1">Annuler</button>
                <button type="submit" class="btn-red flex-1">Oui, supprimer</button>
            </form>
        </div>
    </div>

</main>
</body>

</html>
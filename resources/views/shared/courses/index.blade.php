<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des cours – Gestion des heures</title>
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

        .badge-level {
            display: inline-flex;
            background: rgba(59, 130, 246, 0.15);
            color: #60a5fa;
            border: 1px solid rgba(59, 130, 246, 0.25);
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
    $isAdmin = auth()->user()->isAdmin();
    $prefix = $isAdmin ? 'admin' : 'secretary';
    $themeColor = $isAdmin ? 'blue' : 'purple';
    $bgGradient = $isAdmin ? 'from-blue-500 to-blue-700' : 'from-violet-500 to-purple-700';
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
            Tableau de bord
        </a>

        <a href="{{ route($prefix . '.teachers.index') }}"
            class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            Enseignants
        </a>

        <a href="{{ route($prefix . '.courses.index') }}"
            class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium"
            style="background: rgba({{ $isAdmin ? '59,130,246' : '139,92,246' }}, 0.25); color: {{ $isAdmin ? '#60a5fa' : '#a78bfa' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            Cours
        </a>

        <a href="{{ route($prefix . '.activities.index') }}"
            class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Activités
        </a>

        @if($isAdmin)
            <a href="{{ route('admin.settings.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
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
    showEditModal: false,
    showDeleteModal: false,
    editingCourse: {},
    deletingCourse: null,
    openEdit(course) {
        this.editingCourse = course;
        this.showEditModal = true;
    },
    openDelete(course) {
        this.deletingCourse = course;
        this.showDeleteModal = true;
    }
}">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Gestion des cours</h1>
            <p class="text-gray-400 mt-1 text-sm">Référentiel des cours et filières.</p>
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
                Nouveau cours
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
            <h2 class="text-white font-semibold">Liste des cours</h2>

            {{-- Filtres et Recherche --}}
            <form action="{{ route($prefix . '.courses.index') }}" method="GET" class="flex flex-wrap gap-2">
                <select name="program" class="form-input py-1.5 w-auto">
                    <option value="">Toutes les filières</option>
                    @foreach($programs as $prog)
                        <option value="{{ $prog }}" {{ request('program') == $prog ? 'selected' : '' }}>{{ $prog }}
                        </option>
                    @endforeach
                </select>

                <select name="semester" class="form-input py-1.5 w-auto">
                    <option value="">Tous les semestres</option>
                    <option value="1" {{ request('semester') == '1' ? 'selected' : '' }}>Semestre 1</option>
                    <option value="2" {{ request('semester') == '2' ? 'selected' : '' }}>Semestre 2</option>
                </select>

                <input type="text" name="search" value="{{ $search }}" placeholder="Rechercher (intitulé)..."
                    class="form-input w-48 py-1.5">
                <button type="submit" class="btn-gray btn-sm">Filtrer</button>

                @if($search || $program || $semester)
                    <a href="{{ route($prefix . '.courses.index') }}" class="btn-gray btn-sm flex items-center">Effacer</a>
                @endif
            </form>
        </div>

        @if ($courses->isEmpty())
            <div class="py-10 text-center text-gray-500">
                <p>Aucun cours trouvé.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table>
                    <thead>
                        <tr>
                            <th>Intitulé du cours</th>
                            <th>Filière</th>
                            <th>Niveau / Sem.</th>
                            <th>Volume (h)</th>
                            <th>Crédits</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($courses as $course)
                            <tr>
                                <td>
                                    <span class="text-white font-medium">{{ $course->title }}</span>
                                </td>
                                <td>
                                    <p class="text-gray-300">{{ $course->program }}</p>
                                </td>
                                <td>
                                    <span class="badge-level mr-2">{{ $course->level }}</span>
                                    <span class="text-gray-400 text-sm">Sem. {{ $course->semester }}</span>
                                </td>
                                <td>
                                    <span class="text-emerald-400 font-medium">{{ $course->total_hours }} h</span>
                                </td>
                                <td>
                                    <span class="text-indigo-400 font-medium">{{ $course->credits }}</span>
                                </td>
                                <td>
                                    <div class="flex gap-2">
                                        <a href="{{ route($prefix . '.courses.show', $course->id) }}"
                                            class="btn-sm btn-primary">Détails</a>
                                        <button @click="openEdit({{ $course->toJson() }})"
                                            class="btn-sm btn-gray">Éditer</button>
                                        <button @click="openDelete({{ $course->toJson() }})"
                                            class="btn-sm btn-red">Supprimer</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $courses->links() }}
            </div>
        @endif
    </div>

    {{-- ════ MODAL CRÉATION ════ --}}
    <div class="modal-overlay" x-show="showCreateModal" style="display: none;" x-transition>
        <div class="modal-content" @click.away="showCreateModal = false">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-white">Ajouter un cours</h3>
                <button @click="showCreateModal = false" class="text-gray-400 hover:text-white">&times;</button>
            </div>

            <form action="{{ route($prefix . '.courses.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label">Intitulé du cours <span class="text-red-400">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" class="form-input" required>
                    @error('title') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Filière <span class="text-red-400">*</span></label>
                    <input type="text" name="program" value="{{ old('program') }}" class="form-input" required
                        placeholder="Ex: Informatique, Droit, etc.">
                    @error('program') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="form-label">Niveau <span class="text-red-400">*</span></label>
                        <select name="level" class="form-input" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="L1" {{ old('level') == 'L1' ? 'selected' : '' }}>L1</option>
                            <option value="L2" {{ old('level') == 'L2' ? 'selected' : '' }}>L2</option>
                            <option value="L3" {{ old('level') == 'L3' ? 'selected' : '' }}>L3</option>
                            <option value="M1" {{ old('level') == 'M1' ? 'selected' : '' }}>M1</option>
                            <option value="M2" {{ old('level') == 'M2' ? 'selected' : '' }}>M2</option>
                        </select>
                        @error('level') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Semestre <span class="text-red-400">*</span></label>
                        <select name="semester" class="form-input" required>
                            <option value="">-- Sélectionner --</option>
                            <option value="1" {{ old('semester') == '1' ? 'selected' : '' }}>Semestre 1</option>
                            <option value="2" {{ old('semester') == '2' ? 'selected' : '' }}>Semestre 2</option>
                        </select>
                        @error('semester') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="form-label">Volume total (heures) <span class="text-red-400">*</span></label>
                        <input type="number" min="1" max="1000" name="total_hours" value="{{ old('total_hours', 60) }}"
                            class="form-input" required>
                        @error('total_hours') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Crédits ECTS <span class="text-red-400">*</span></label>
                        <input type="number" min="1" max="30" name="credits" value="{{ old('credits', 3) }}"
                            class="form-input" required>
                        @error('credits') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showCreateModal = false" class="btn-gray">Annuler</button>
                    <button type="submit" class="btn-primary">Créer le cours</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ════ MODAL ÉDITION ════ --}}
    <div class="modal-overlay" x-show="showEditModal" style="display: none;" x-transition>
        <div class="modal-content" @click.away="showEditModal = false">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-bold text-white">Modifier le cours</h3>
                <button @click="showEditModal = false" class="text-gray-400 hover:text-white">&times;</button>
            </div>

            <form :action="`{{ url('/' . $prefix . '/courses') }}/${editingCourse.id}`" method="POST">
                @csrf @method('PUT')

                <div class="mb-4">
                    <label class="form-label">Intitulé du cours <span class="text-red-400">*</span></label>
                    <input type="text" name="title" x-model="editingCourse.title" class="form-input" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Filière <span class="text-red-400">*</span></label>
                    <input type="text" name="program" x-model="editingCourse.program" class="form-input" required>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="form-label">Niveau <span class="text-red-400">*</span></label>
                        <select name="level" x-model="editingCourse.level" class="form-input" required>
                            <option value="L1">L1</option>
                            <option value="L2">L2</option>
                            <option value="L3">L3</option>
                            <option value="M1">M1</option>
                            <option value="M2">M2</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Semestre <span class="text-red-400">*</span></label>
                        <select name="semester" x-model="editingCourse.semester" class="form-input" required>
                            <option value="1">Semestre 1</option>
                            <option value="2">Semestre 2</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="form-label">Volume total (heures) <span class="text-red-400">*</span></label>
                        <input type="number" min="1" max="1000" name="total_hours" x-model="editingCourse.total_hours"
                            class="form-input" required>
                    </div>
                    <div>
                        <label class="form-label">Crédits ECTS <span class="text-red-400">*</span></label>
                        <input type="number" min="1" max="30" name="credits" x-model="editingCourse.credits"
                            class="form-input" required>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showEditModal = false" class="btn-gray">Annuler</button>
                    <button type="submit" class="btn-primary">Enregistrer</button>
                </div>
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
                Voulez-vous vraiment supprimer le cours <strong class="text-white"
                    x-text="deletingCourse?.title"></strong> ?
            </p>

            <form :action="`{{ url('/' . $prefix . '/courses') }}/${deletingCourse?.id}`" method="POST"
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
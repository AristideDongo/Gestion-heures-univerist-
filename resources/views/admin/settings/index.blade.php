<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramétrage – Gestion des heures</title>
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

        .tab-btn {
            padding: 0.6rem 1.2rem;
            border-radius: 0.6rem;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }

        .tab-btn.active {
            background: #3b82f6;
            color: white;
        }

        .tab-btn:not(.active) {
            background: rgba(255, 255, 255, 0.06);
            color: #94a3b8;
        }

        .tab-btn:not(.active):hover {
            background: rgba(255, 255, 255, 0.10);
            color: white;
        }

        .tab-panel {
            display: none;
        }

        .tab-panel.active {
            display: block;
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

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.3);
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

        .badge-active {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            background: rgba(16, 185, 129, 0.2);
            color: #34d399;
            border: 1px solid rgba(16, 185, 129, 0.3);
            padding: 0.15rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .badge-archived {
            display: inline-flex;
            background: rgba(100, 116, 139, 0.2);
            color: #64748b;
            border: 1px solid rgba(100, 116, 139, 0.3);
            padding: 0.15rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.72rem;
        }

        .badge-inactive {
            display: inline-flex;
            background: rgba(251, 191, 36, 0.15);
            color: #fbbf24;
            border: 1px solid rgba(251, 191, 36, 0.25);
            padding: 0.15rem 0.6rem;
            border-radius: 9999px;
            font-size: 0.72rem;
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

        .range-input {
            -webkit-appearance: none;
            width: 100%;
            height: 6px;
            border-radius: 3px;
            background: rgba(255, 255, 255, 0.1);
            outline: none;
        }

        .range-input::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #3b82f6;
            cursor: pointer;
            box-shadow: 0 0 8px rgba(59, 130, 246, 0.5);
        }
    </style>
</head>

<body x-data="{
    tab: '{{ request('tab', 'years') }}',
    selectedYearForRates: '{{ $activeYear?->id ?? '' }}',
    showUserModal: false,
    editMode: false,
    userId: null,
    userForm: { first_name: '', last_name: '', email: '', role: 'secretary' }
}" class="flex">
    @include('shared.partials._globals')

    {{-- Sidebar --}}
    <aside class="sidebar w-64 flex-shrink-0 flex flex-col p-4">
        <div class="flex items-center gap-3 mb-8 px-2">
            <div
                class="brand-logo w-12 h-12 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                </svg>
            </div>
            <div>
                <p class="font-bold text-white text-sm">Gestion des heures</p>
                <p class="text-xs text-gray-400">Administration</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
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
            <a href="{{ route('admin.settings.index') }}"
                class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                </svg>
                Paramétrage
            </a>
        </nav>
        <div class="border-t border-white/10 pt-4 mt-4">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div
                    class="w-9 h-9 rounded-full bg-gradient-to-br from-blue-400 to-indigo-600 flex items-center justify-center text-white text-sm font-bold">
                    {{ auth()->user()->initials }}
                </div>
                <div>
                    <p class="text-sm font-medium text-white">{{ auth()->user()->full_name }}</p>
                    <p class="text-xs text-blue-400">{{ auth()->user()->role_label }}</p>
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
    <main class="flex-1 overflow-y-auto p-8">
        <div class="mb-6 flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Paramétrage &amp; Configuration</h1>
                <p class="text-gray-400 mt-1 text-sm">Gérez les années académiques, les taux horaires et les paramètres généraux.</p>
            </div>
            <button onclick="window.location.reload()" title="Actualiser" class="bg-white/10 hover:bg-white/20 text-white px-3 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Actualiser
            </button>
        </div>

        {{-- Alertes --}}
        @if (session('success'))
            <div class="alert alert-success">✅ {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">❌ {{ session('error') }}</div>
        @endif

        {{-- Onglets --}}
        <div class="flex gap-2 mb-6">
            <button class="tab-btn" :class="tab === 'years' ? 'active' : ''" @click="tab = 'years'">
                📅 Années académiques
            </button>
            <button class="tab-btn" :class="tab === 'rates' ? 'active' : ''" @click="tab = 'rates'">
                💰 Taux horaires
            </button>
            <button class="tab-btn" :class="tab === 'general' ? 'active' : ''" @click="tab = 'general'">
                ⚙️ Paramètres généraux
            </button>
            <button class="tab-btn" :class="tab === 'access' ? 'active' : ''" @click="tab = 'access'">
                🔐 Gestion des accès
            </button>
        </div>

        {{-- ════ ONGLET 1 : ANNÉES ACADÉMIQUES ════ --}}
        <div class="tab-panel" :class="tab === 'years' ? 'active' : ''">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Formulaire création --}}
                <div class="card p-6">
                    <h2 class="text-white font-semibold mb-4 flex items-center gap-2">
                        <span
                            class="w-6 h-6 rounded-full bg-blue-500/30 flex items-center justify-center text-blue-400 text-xs">+</span>
                        Nouvelle année
                    </h2>
                    <form method="POST" action="{{ route('admin.settings.academic-years.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Libellé <span class="text-red-400">*</span></label>
                            <input name="label" type="text" class="form-input" placeholder="2025-2026"
                                value="{{ old('label') }}" required>
                            @error('label') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date de début <span class="text-red-400">*</span></label>
                            <input name="start_date" type="date" class="form-input" value="{{ old('start_date') }}"
                                required>
                            @error('start_date') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Date de fin <span class="text-red-400">*</span></label>
                            <input name="end_date" type="date" class="form-input" value="{{ old('end_date') }}"
                                required>
                            @error('end_date') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-primary w-full">Créer l'année</button>
                    </form>
                </div>

                {{-- Liste des années --}}
                <div class="card p-6 lg:col-span-2">
                    <h2 class="text-white font-semibold mb-4">Liste des années académiques</h2>
                    @if ($academicYears->isEmpty())
                        <p class="text-gray-500 text-sm text-center py-8">Aucune année académique créée.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Année</th>
                                        <th>Période</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($academicYears as $year)
                                        <tr>
                                            <td class="text-white font-medium">{{ $year->label }}</td>
                                            <td class="text-gray-400 text-xs">
                                                {{ $year->start_date->format('d/m/Y') }} →
                                                {{ $year->end_date->format('d/m/Y') }}
                                            </td>
                                            <td>
                                                @if ($year->is_active)
                                                    <span class="badge-active">● Active</span>
                                                @elseif ($year->is_archived)
                                                    <span class="badge-archived">Archivée</span>
                                                @else
                                                    <span class="badge-inactive">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="flex gap-2">
                                                    @if (!$year->is_active)
                                                        <form method="POST"
                                                            action="{{ route('admin.settings.academic-years.activate', $year) }}">
                                                            @csrf @method('PUT')
                                                            <button type="submit" class="btn-sm btn-green">Activer</button>
                                                        </form>
                                                    @endif
                                                    @if (!$year->is_active && !$year->is_archived)
                                                        <form method="POST"
                                                            action="{{ route('admin.settings.academic-years.archive', $year) }}">
                                                            @csrf @method('PUT')
                                                            <button type="submit" class="btn-sm btn-gray">Archiver</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ════ ONGLET 2 : TAUX HORAIRES ════ --}}
        <div class="tab-panel" :class="tab === 'rates' ? 'active' : ''">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Formulaire taux --}}
                <div class="card p-6">
                    <h2 class="text-white font-semibold mb-4">Définir un taux</h2>
                    <form method="POST" action="{{ route('admin.settings.hourly-rates.upsert') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Année académique</label>
                            <select name="academic_year_id" class="form-input" x-model="selectedYearForRates">
                                <option value="">-- Sélectionner --</option>
                                @foreach ($allAcademicYears as $yr)
                                    <option value="{{ $yr->id }}" {{ $activeYear?->id == $yr->id ? 'selected' : '' }}>
                                        {{ $yr->label }} {{ $yr->is_active ? '(Active)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('academic_year_id') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Grade</label>
                            <select name="grade" class="form-input">
                                @foreach ($grades as $grade)
                                    <option value="{{ $grade }}">{{ $grade }}</option>
                                @endforeach
                            </select>
                            @error('grade') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Taux (FCFA/h)</label>
                            <input name="rate" type="number" step="0.01" min="0" class="form-input" placeholder="5000"
                                required>
                            @error('rate') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="btn-primary w-full">Enregistrer le taux</button>
                    </form>
                </div>

                {{-- Tableau des taux de l'année active --}}
                <div class="card p-6 lg:col-span-2">
                    <h2 class="text-white font-semibold mb-1">
                        Taux en vigueur
                        @if ($activeYear)
                            <span class="text-blue-400 text-sm font-normal">– {{ $activeYear->label }}</span>
                        @endif
                    </h2>
                    @if (!$activeYear)
                        <p class="text-gray-500 text-sm mt-4">Aucune année académique active. Activez-en une dans l'onglet «
                            Années ».</p>
                    @elseif (empty($hourlyRates))
                        <p class="text-gray-500 text-sm mt-4">Aucun taux défini pour l'année active.</p>
                    @else
                        <div class="mt-4 space-y-3">
                            @foreach ($grades as $grade)
                                @php $rate = $hourlyRates[$grade] ?? null; @endphp
                                <div class="flex items-center justify-between p-4 rounded-xl"
                                    style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07)">
                                    <div>
                                        <p class="text-white font-medium text-sm">{{ $grade }}</p>
                                        <p class="text-gray-500 text-xs mt-0.5">Grade enseignant</p>
                                    </div>
                                    <div class="text-right">
                                        @if ($rate)
                                            <p class="text-emerald-400 font-bold text-lg">{{ number_format($rate, 0, ',', ' ') }}
                                            </p>
                                            <p class="text-gray-500 text-xs">FCFA / heure</p>
                                        @else
                                            <p class="text-gray-600 text-sm italic">Non défini</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ════ ONGLET 3 : PARAMÈTRES GÉNÉRAUX ════ --}}
        <div class="tab-panel" :class="tab === 'general' ? 'active' : ''">
            <div class="card p-8 max-w-2xl">
                <h2 class="text-white font-semibold mb-6">Informations générales</h2>
                <form method="POST" action="{{ route('admin.settings.general.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Nom de l'université</label>
                        <input name="university_name" type="text" class="form-input"
                            value="{{ old('university_name', $allSettings->firstWhere('key', 'university_name')?->value) }}"
                            required>
                        @error('university_name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email de contact</label>
                        <input name="university_email" type="email" class="form-input"
                            value="{{ old('university_email', $allSettings->firstWhere('key', 'university_email')?->value) }}"
                            required>
                        @error('university_email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="form-label">Grades enseignants</label>
                            <textarea name="teacher_grades" rows="5" class="form-input" required>{{ old('teacher_grades', $allSettings->firstWhere('key', 'teacher_grades')?->value ?? implode("\n", $grades)) }}</textarea>
                            <p class="text-gray-600 text-xs mt-1">Un choix par ligne.</p>
                            @error('teacher_grades') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label">Statuts enseignants</label>
                            <textarea name="teacher_statuses" rows="5" class="form-input" required>{{ old('teacher_statuses', $allSettings->firstWhere('key', 'teacher_statuses')?->value ?? implode("\n", $teacherStatuses)) }}</textarea>
                            <p class="text-gray-600 text-xs mt-1">Un choix par ligne.</p>
                            @error('teacher_statuses') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="form-label">DÃ©partements</label>
                            <textarea name="teacher_departments" rows="5" class="form-input" required>{{ old('teacher_departments', $allSettings->firstWhere('key', 'teacher_departments')?->value ?? implode("\n", $teacherDepartments)) }}</textarea>
                            <p class="text-gray-600 text-xs mt-1">Un choix par ligne.</p>
                            @error('teacher_departments') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Seuil avec slider Alpine.js --}}
                    <div class="mb-6"
                        x-data="{ threshold: {{ $allSettings->firstWhere('key', 'complementary_hours_threshold')?->value ?? 192 }} }">
                        <label class="form-label">
                            Seuil heures complémentaires :
                            <span class="text-blue-400 font-bold" x-text="threshold + ' h/an'"></span>
                        </label>
                        <input type="range" name="complementary_hours_threshold" class="range-input mt-2" min="100"
                            max="500" step="8" x-model="threshold">
                        <div class="flex justify-between text-xs text-gray-600 mt-1">
                            <span>100h</span>
                            <span>300h</span>
                            <span>500h</span>
                        </div>
                        @error('complementary_hours_threshold') <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Upload logo --}}
                    <div class="mb-6">
                        <label class="form-label">Logo de l'université</label>
                        @php $logoPath = $allSettings->firstWhere('key', 'university_logo')?->value; @endphp
                        @if ($logoPath)
                            <div class="mb-2 flex items-center gap-3">
                                <img src="{{ Storage::url($logoPath) }}" alt="Logo actuel"
                                    class="h-12 w-auto rounded-lg bg-white/10 p-1">
                                <span class="text-gray-500 text-xs">Logo actuel</span>
                            </div>
                        @endif
                        <input name="university_logo" type="file" accept="image/*"
                            class="form-input py-2 cursor-pointer">
                        <p class="text-gray-600 text-xs mt-1">JPEG, PNG ou SVG — 2 Mo max</p>
                        @error('university_logo') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-primary">Sauvegarder les paramètres</button>
                </form>
            </div>
        </div>

        {{-- ════ ONGLET 4 : GESTION DES ACCÈS ════ --}}
        <div class="tab-panel" :class="tab === 'access' ? 'active' : ''">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-xl font-bold text-white">Gestion des accès administratifs</h3>
                    <p class="text-sm text-gray-400">Gérez les comptes Admin et Secrétaire du système.</p>
                </div>
                <button @click="showUserModal = true; editMode = false; userForm = {first_name: '', last_name: '', email: '', role: 'secretary'}" class="btn-primary flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Nouvel accès
                </button>
            </div>

            <div class="card overflow-hidden">
                <table class="w-full">
                    <thead class="bg-white/5 border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Utilisateur</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Email</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-400 uppercase">Rôle</th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-400 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($adminUsers as $u)
                            <tr class="hover:bg-white/5 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-blue-500/20 flex items-center justify-center text-blue-400 font-bold text-xs border border-blue-500/30">
                                            {{ $u->initials }}
                                        </div>
                                        <span class="text-sm font-medium text-white">{{ $u->full_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-400">{{ $u->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-0.5 rounded-lg text-[10px] font-bold uppercase 
                                        {{ $u->role === 'admin' ? 'bg-red-500/20 text-red-400 border border-red-500/30' : '' }}
                                        {{ $u->role === 'secretary' ? 'bg-purple-500/20 text-purple-400 border border-purple-500/30' : '' }}
                                        {{ $u->role === 'director' ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : '' }}
                                        {{ $u->role === 'accountant' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : '' }}
                                    ">
                                        {{ $u->role_label }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <button @click="showUserModal = true; editMode = true; userId = {{ $u->id }}; userForm = {first_name: '{{ $u->first_name }}', last_name: '{{ $u->last_name }}', email: '{{ $u->email }}', role: '{{ $u->role }}'}" 
                                                class="p-2 text-gray-400 hover:text-blue-400 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        @if($u->id !== auth()->id())
                                            <form action="{{ route('admin.settings.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Supprimer cet accès ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="p-2 text-gray-400 hover:text-red-400 transition-colors">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination des accès --}}
            <div class="mt-4">
                {{ $adminUsers->links() }}
            </div>
        </div>

        {{-- Modal Ajout/Modification Utilisateur --}}
        <div x-show="showUserModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4" x-cloak>
            <div @click="showUserModal = false" class="absolute inset-0 bg-slate-950/80 backdrop-blur-sm"></div>
            <div class="card w-full max-w-md relative z-10 p-6 shadow-2xl border-white/10" @click.stop>
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-xl font-bold text-white" x-text="editMode ? 'Modifier l\'accès' : 'Nouvel accès administratif'"></h3>
                    <button @click="showUserModal = false" class="text-gray-400 hover:text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form :action="editMode ? '{{ url('admin/settings/users') }}/' + userId : '{{ route('admin.settings.users.store') }}'" method="POST">
                    @csrf
                    <template x-if="editMode">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="form-label">Prénom</label>
                            <input type="text" name="first_name" x-model="userForm.first_name" required class="form-input">
                        </div>
                        <div>
                            <label class="form-label">Nom</label>
                            <input type="text" name="last_name" x-model="userForm.last_name" required class="form-input">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Email Professionnel</label>
                        <input type="email" name="email" x-model="userForm.email" required class="form-input">
                    </div>

                    <div class="mb-6">
                        <label class="form-label">Rôle assigné</label>
                        <select name="role" x-model="userForm.role" required class="form-input">
                            <option value="secretary">Secrétaire principal</option>
                            <option value="admin">Administrateur</option>
                            <option value="director">Directeur</option>
                            <option value="accountant">Comptable</option>
                        </select>
                        <p class="text-[10px] text-gray-500 mt-2 italic">
                            * Un mot de passe provisoire sera généré et devra être changé à la première connexion.
                        </p>
                    </div>

                    <div class="flex gap-3 mt-8">
                        <button type="button" @click="showUserModal = false" class="flex-1 px-4 py-2 rounded-lg bg-white/5 text-gray-400 hover:bg-white/10 transition-all font-medium border border-white/10">
                            Annuler
                        </button>
                        <button type="submit" class="flex-1 btn-primary">
                            <span x-text="editMode ? 'Mettre à jour' : 'Créer l\'accès'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>

</html>

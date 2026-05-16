<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail du cours – Gestion des heures</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * { font-family: 'Inter', sans-serif; }
        body { background: #0f172a; color: white; min-height: 100vh; }
        .sidebar { background: rgba(255,255,255,0.05); border-right: 1px solid rgba(255,255,255,0.08); min-height: 100vh; }
        .nav-item { transition: all 0.2s ease; border-radius: 0.75rem; }
        .nav-item:hover { background: rgba(59,130,246,0.15); }
        .nav-item.active { background: rgba(59,130,246,0.25); color: #60a5fa; }
        .card { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 1rem; }
        
        .form-input {
            background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.15);
            color: white; border-radius: 0.6rem; padding: 0.6rem 0.9rem;
            width: 100%; font-size: 0.875rem; transition: border-color 0.2s;
        }
        .form-input:focus { outline: none; border-color: #3b82f6; background: rgba(255,255,255,0.10); }
        .form-label { display: block; font-size: 0.8rem; font-weight: 500; color: #94a3b8; margin-bottom: 0.4rem; }
        .btn-primary { background: linear-gradient(135deg,#3b82f6,#1d4ed8); color: white; padding: 0.55rem 1.2rem; border-radius: 0.6rem; font-size: 0.85rem; font-weight: 500; border: none; cursor: pointer; transition: all 0.2s; }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); }
        .btn-sm { padding: 0.35rem 0.85rem; font-size: 0.78rem; border-radius: 0.5rem; border: none; cursor: pointer; font-weight: 500; transition: all 0.2s; }
        .btn-gray { background: rgba(100,116,139,0.2); color: #94a3b8; border: 1px solid rgba(100,116,139,0.3); }
        .btn-gray:hover { background: rgba(100,116,139,0.35); }
        .btn-red { background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid rgba(239,68,68,0.25); }
        .btn-red:hover { background: rgba(239,68,68,0.3); }
        
        .alert { padding: 0.75rem 1rem; border-radius: 0.75rem; font-size: 0.85rem; margin-bottom: 1.5rem; }
        .alert-success { background: rgba(16,185,129,0.15); border: 1px solid rgba(16,185,129,0.3); color: #34d399; }
        .alert-error { background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3); color: #f87171; }

        .modal-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 50; display: flex; align-items: center; justify-content: center; }
        .modal-content { background: #1e293b; border: 1px solid rgba(255,255,255,0.1); border-radius: 1.25rem; width: 100%; max-width: 32rem; max-height: 90vh; overflow-y: auto; padding: 1.5rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); }
        
        .badge-level { display:inline-flex; background:rgba(59,130,246,0.15); color:#60a5fa; border:1px solid rgba(59,130,246,0.25); padding:0.15rem 0.6rem; border-radius:9999px; font-size:0.72rem; font-weight: 600; }
        .sequence-card { background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06); border-radius: 0.75rem; margin-bottom: 1rem; }
        .resource-item { background: rgba(0,0,0,0.2); border: 1px solid rgba(255,255,255,0.05); border-radius: 0.5rem; padding: 0.75rem; margin-top: 0.5rem; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body x-data="{
    showSequenceModal: false,
    showResourceModal: false,
    showDeleteModal: false,
    
    editingSequence: { id: '', title: '', order: '' },
    editingResource: { id: '', type: '', complexity_level: '1', is_update: false },
    activeSequenceId: null,
    
    deleteTarget: { type: '', id: '', title: '' },
    
    openNewSequence() {
        this.editingSequence = { id: '', title: '', order: '' };
        this.showSequenceModal = true;
    },
    
    openEditSequence(sequence) {
        this.editingSequence = { ...sequence };
        this.showSequenceModal = true;
    },
    
    openNewResource(sequenceId) {
        this.editingResource = { id: '', type: 'contenu', complexity_level: '1', is_update: false };
        this.activeSequenceId = sequenceId;
        this.showResourceModal = true;
    },
    
    openEditResource(resource, sequenceId) {
        this.editingResource = { ...resource };
        this.activeSequenceId = sequenceId;
        this.showResourceModal = true;
    },
    
    openDelete(type, id, title) {
        this.deleteTarget = { type, id, title };
        this.showDeleteModal = true;
    }
}" class="flex">

    {{-- Sidebar (Dynamic based on role) --}}
    @php
        $isAdmin = auth()->user()->isAdmin();
        $prefix = $isAdmin ? 'admin' : 'secretary';
        $themeColor = $isAdmin ? 'blue' : 'purple';
        $bgGradient = $isAdmin ? 'from-blue-500 to-blue-700' : 'from-violet-500 to-purple-700';
    @endphp

    <aside class="sidebar w-64 flex-shrink-0 flex flex-col p-4">
        <div class="flex items-center gap-3 mb-8 px-2">
            <div class="brand-logo w-12 h-12 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/>
                </svg>
            </div>
            <div>
                <p class="font-bold text-white text-sm">Gestion des heures</p>
                <p class="text-xs text-{{ $themeColor }}-400">{{ auth()->user()->role_label }}</p>
            </div>
        </div>
        <nav class="flex-1 space-y-1">
            <a href="{{ route($prefix . '.dashboard') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Tableau de bord
            </a>
            
            <a href="{{ route($prefix . '.teachers.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                Enseignants
            </a>

            <a href="{{ route($prefix . '.courses.index') }}" class="nav-item active flex items-center gap-3 px-3 py-2.5 text-sm font-medium" style="background: rgba({{ $isAdmin ? '59,130,246' : '139,92,246' }}, 0.25); color: {{ $isAdmin ? '#60a5fa' : '#a78bfa' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                Cours
            </a>

            <a href="{{ route($prefix . '.activities.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                Activités
            </a>

            @if($isAdmin)
            <a href="{{ route('admin.settings.index') }}" class="nav-item flex items-center gap-3 px-3 py-2.5 text-sm text-gray-400 hover:bg-{{ $themeColor }}-500/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                Paramétrage
            </a>
            @endif
        </nav>
        <div class="border-t border-white/10 pt-4 mt-4">
            <div class="flex items-center gap-3 px-2 mb-3">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br {{ $bgGradient }} flex items-center justify-center text-white text-sm font-bold">
                    {{ auth()->user()->initials }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-white truncate">{{ auth()->user()->full_name }}</p>
                    <p class="text-xs text-{{ $themeColor }}-400">{{ auth()->user()->role_label }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 px-3 py-2 text-sm text-red-400 hover:bg-red-500/10 rounded-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- Contenu principal --}}
    <main class="flex-1 overflow-y-auto p-8 relative">
        <a href="{{ route($prefix . '.courses.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white mb-6 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Retour aux cours
        </a>

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-white">{{ $course->title }}</h1>
                <p class="text-gray-400 mt-1 text-sm">
                    Filière: {{ $course->program }} • Niveau: <span class="badge-level">{{ $course->level }}</span> • Semestre {{ $course->semester }}
                    • {{ $course->total_hours }}h • {{ $course->credits }} crédits
                </p>
            </div>
            <button @click="openNewSequence()" class="btn-primary flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nouvelle Séquence
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        {{-- Séquences & Ressources --}}
        @if($course->sequences->isEmpty())
            <div class="card p-10 text-center text-gray-500">
                <p>Aucune séquence n'a encore été ajoutée à ce cours.</p>
            </div>
        @else
            <div class="space-y-4">
                @foreach($course->sequences->sortBy('order') as $sequence)
                    <div class="sequence-card p-5">
                        <div class="flex items-center justify-between border-b border-white/5 pb-3 mb-3">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded bg-white/5 flex items-center justify-center text-gray-400 text-sm font-bold">{{ $sequence->order }}</span>
                                <h3 class="text-lg font-semibold text-white">{{ $sequence->title }}</h3>
                            </div>
                            <div class="flex gap-2">
                                <button @click="openNewResource({{ $sequence->id }})" class="btn-sm btn-primary">Ajouter une ressource</button>
                                <button @click="openEditSequence({{ $sequence->toJson() }})" class="btn-sm btn-gray">Éditer</button>
                                <button @click="openDelete('sequences', {{ $sequence->id }}, '{{ addslashes($sequence->title) }}')" class="btn-sm btn-red">Supprimer</button>
                            </div>
                        </div>

                        {{-- Liste des ressources --}}
                        @if($sequence->resources->isEmpty())
                            <p class="text-xs text-gray-500 italic px-2">Aucune ressource dans cette séquence.</p>
                        @else
                            <div class="space-y-2">
                                @foreach($sequence->resources as $resource)
                                    <div class="resource-item">
                                        <div class="flex items-center gap-4">
                                            <div class="w-8 h-8 rounded-full bg-{{ $themeColor }}-500/20 text-{{ $themeColor }}-400 flex items-center justify-center">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm font-medium text-white capitalize">{{ $resource->type }}</p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="text-xs text-gray-400">Niv. {{ $resource->complexity_level }}</span>
                                                    @if($resource->is_update)
                                                        <span class="text-[10px] bg-yellow-500/20 text-yellow-400 px-1.5 py-0.5 rounded">Mise à jour</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-4">
                                            <div class="text-right">
                                                <p class="text-emerald-400 font-bold text-sm">{{ $resource->hours_calculated }} h</p>
                                                <p class="text-[10px] text-gray-500 uppercase tracking-wider">Calculé</p>
                                            </div>
                                            <div class="flex gap-1">
                                                <button @click="openEditResource({{ $resource->toJson() }}, {{ $sequence->id }})" class="p-1.5 text-gray-400 hover:text-white bg-white/5 hover:bg-white/10 rounded transition-colors" title="Éditer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                </button>
                                                <button @click="openDelete('resources', {{ $resource->id }}, '{{ addslashes($resource->type) }}')" class="p-1.5 text-red-400 hover:text-red-300 bg-red-500/10 hover:bg-red-500/20 rounded transition-colors" title="Supprimer">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        {{-- ════ MODAL SÉQUENCE ════ --}}
        <div class="modal-overlay" x-show="showSequenceModal" style="display: none;" x-transition>
            <div class="modal-content" @click.away="showSequenceModal = false">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-white" x-text="editingSequence.id ? 'Modifier la séquence' : 'Ajouter une séquence'"></h3>
                    <button @click="showSequenceModal = false" class="text-gray-400 hover:text-white">&times;</button>
                </div>
                
                <form :action="editingSequence.id ? `{{ url('/' . $prefix . '/sequences') }}/${editingSequence.id}` : `{{ route($prefix . '.sequences.store') }}`" method="POST">
                    @csrf 
                    <template x-if="editingSequence.id"><input type="hidden" name="_method" value="PUT"></template>
                    <input type="hidden" name="course_id" value="{{ $course->id }}">
                    
                    <div class="mb-4">
                        <label class="form-label">Titre de la séquence <span class="text-red-400">*</span></label>
                        <input type="text" name="title" x-model="editingSequence.title" class="form-input" required>
                    </div>
                    
                    <div class="mb-6">
                        <label class="form-label">Ordre</label>
                        <input type="number" min="0" name="order" x-model="editingSequence.order" class="form-input">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="showSequenceModal = false" class="btn-gray">Annuler</button>
                        <button type="submit" class="btn-primary">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ════ MODAL RESSOURCE ════ --}}
        <div class="modal-overlay" x-show="showResourceModal" style="display: none;" x-transition>
            <div class="modal-content" @click.away="showResourceModal = false">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold text-white" x-text="editingResource.id ? 'Modifier la ressource' : 'Ajouter une ressource'"></h3>
                    <button @click="showResourceModal = false" class="text-gray-400 hover:text-white">&times;</button>
                </div>
                
                <form :action="editingResource.id ? `{{ url('/' . $prefix . '/resources') }}/${editingResource.id}` : `{{ route($prefix . '.resources.store') }}`" method="POST">
                    @csrf 
                    <template x-if="editingResource.id"><input type="hidden" name="_method" value="PUT"></template>
                    <input type="hidden" name="sequence_id" :value="activeSequenceId">
                    
                    <div class="mb-4">
                        <label class="form-label">Type de ressource <span class="text-red-400">*</span></label>
                        <select name="type" x-model="editingResource.type" class="form-input" required>
                            <option value="contenu">Contenu simple</option>
                            <option value="video">Vidéo</option>
                            <option value="quiz">Quiz</option>
                            <option value="interactif">Activité interactive</option>
                            <option value="evaluation">Évaluation</option>
                        </select>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label">Niveau de complexité <span class="text-red-400">*</span></label>
                        <select name="complexity_level" x-model="editingResource.complexity_level" class="form-input" required>
                            <option value="1">Niveau 1 (Standard)</option>
                            <option value="2">Niveau 2 (Avancé, 25% interactivité)</option>
                            <option value="3">Niveau 3 (Haute qualité, simulation)</option>
                        </select>
                    </div>

                    <div class="mb-6 flex items-center gap-3">
                        <input type="checkbox" name="is_update" id="is_update" x-model="editingResource.is_update" value="1" class="w-4 h-4 text-blue-500 rounded border-gray-600 bg-gray-700">
                        <label for="is_update" class="text-sm font-medium text-white cursor-pointer">Ceci est une mise à jour d'une ressource existante (coefficient réduit)</label>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-white/10 pt-4 mt-2">
                        <button type="button" @click="showResourceModal = false" class="btn-gray">Annuler</button>
                        <button type="submit" class="btn-primary">Enregistrer et Calculer</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ════ MODAL SUPPRESSION ════ --}}
        <div class="modal-overlay" x-show="showDeleteModal" style="display: none;" x-transition>
            <div class="modal-content text-center max-w-sm" @click.away="showDeleteModal = false">
                <div class="w-16 h-16 rounded-full bg-red-500/20 text-red-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2">Confirmer la suppression</h3>
                <p class="text-gray-400 text-sm mb-6">
                    Voulez-vous vraiment supprimer cet élément : <strong class="text-white" x-text="deleteTarget.title"></strong> ?
                </p>
                
                <form :action="`{{ url('/' . $prefix) }}/${deleteTarget.type}/${deleteTarget.id}`" method="POST" class="flex gap-3 justify-center">
                    @csrf @method('DELETE')
                    <button type="button" @click="showDeleteModal = false" class="btn-gray flex-1">Annuler</button>
                    <button type="submit" class="btn-red flex-1">Oui, supprimer</button>
                </form>
            </div>
        </div>

    </main>
</body>
</html>

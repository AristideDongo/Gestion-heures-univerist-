<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Gestion des heures - Plateforme de gestion des ressources pedagogiques de l'UVCI">
    <title>Connexion - Gestion des heures | UVCI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="gradient-bg min-h-screen">
    <main class="min-h-screen grid lg:grid-cols-[1.05fr_0.95fr]">
        <section class="login-visual-panel hidden lg:flex flex-col justify-between p-10 xl:p-14 text-white">
            <div class="flex items-center gap-3">
                <div class="brand-logo w-14 h-14 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                </div>
                <div>
                    <p class="text-lg font-bold">Gestion des heures</p>
                    <p class="text-sm text-slate-300">Universite Virtuelle de Cote d'Ivoire</p>
                </div>
            </div>

            <div class="max-w-xl">
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-300">Gestion pedagogique</p>
                <h1 class="mt-5 text-4xl xl:text-5xl font-bold leading-tight">
                    Pilotez les ressources, les activites et les heures avec clarte.
                </h1>
                <p class="mt-5 text-base text-slate-300 leading-7">
                    Une interface sobre pour suivre les enseignants, valider les activites et produire les recapitulatif sans perdre le fil.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 text-sm">
                <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
                    <p class="text-2xl font-bold">01</p>
                    <p class="mt-1 text-slate-300">Connexion securisee</p>
                </div>
                <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
                    <p class="text-2xl font-bold">02</p>
                    <p class="mt-1 text-slate-300">Roles separes</p>
                </div>
                <div class="rounded-lg border border-slate-800 bg-slate-900 p-4">
                    <p class="text-2xl font-bold">03</p>
                    <p class="mt-1 text-slate-300">Suivi horaire</p>
                </div>
            </div>
        </section>

        <section class="login-form-panel flex items-center justify-center px-4 py-10 sm:px-6 lg:px-10">
            <div class="w-full max-w-md">
                <div class="lg:hidden mb-8 flex flex-col items-center text-center">
                    <div class="brand-logo w-20 h-20 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        </svg>
                    </div>
                    <h1 class="text-2xl font-bold text-slate-950">Gestion des heures</h1>
                    <p class="text-sm text-slate-500">Universite Virtuelle de Cote d'Ivoire</p>
                </div>

                <div class="glass-card p-7 sm:p-8">
                    <div class="mb-7">
                        <p class="text-sm font-semibold text-[#8f249c]">Bienvenue</p>
                        <h2 class="mt-1 text-2xl font-bold text-slate-950">Connexion</h2>
                        <p class="mt-2 text-sm text-slate-500">Accedez a votre espace de gestion pedagogique.</p>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form id="login-form" method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="form-label">Adresse email</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                    </svg>
                                </span>
                                <input id="email" name="email" type="email" autocomplete="email" required autofocus
                                    value="{{ old('email') }}" placeholder="votre@email.uvci.edu"
                                    class="input-field w-full pl-10 pr-4 py-3 text-sm">
                            </div>
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ showPassword: false }">
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="password" class="form-label mb-0">Mot de passe</label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#8f249c] hover:text-[#6f1d7d]">
                                        Mot de passe oublie ?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>
                                <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                                    autocomplete="current-password" required placeholder="Votre mot de passe"
                                    class="input-field w-full pl-10 pr-12 py-3 text-sm">
                                <button type="button" @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-700">
                                    <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg x-show="showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display:none">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M3 3l18 18" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center">
                            <input id="remember_me" name="remember" type="checkbox"
                                class="h-4 w-4 rounded border-slate-300 text-[#8f249c] focus:ring-[#8f249c]">
                            <label for="remember_me" class="ml-2 text-sm text-slate-600">Rester connecte</label>
                        </div>

                        <button id="submit-btn" type="submit" class="btn-primary w-full px-4 py-3 text-sm font-semibold">
                            <span id="btn-text">Se connecter</span>
                            <span id="btn-loading" class="hidden">Connexion en cours...</span>
                        </button>
                    </form>

                    <div class="mt-8 border-t border-slate-200 pt-5 text-center text-xs text-slate-500">
                        <p>&copy; {{ date('Y') }} UVCI - Tous droits reserves</p>
                        <p class="mt-1">Pilotage des heures pedagogiques</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        document.getElementById('login-form').addEventListener('submit', function () {
            document.getElementById('btn-text').classList.add('hidden');
            document.getElementById('btn-loading').classList.remove('hidden');
            document.getElementById('submit-btn').disabled = true;
        });
    </script>
</body>

</html>

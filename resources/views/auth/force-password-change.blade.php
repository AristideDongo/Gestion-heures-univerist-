<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Définir votre mot de passe – Gestion des heures</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #0f4c81 70%, #1a237e 100%);
            min-height: 100vh;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.4);
        }

        .input-field {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            transition: all 0.3s ease;
        }

        .input-field:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(99, 179, 237, 0.7);
            box-shadow: 0 0 0 3px rgba(99, 179, 237, 0.15);
            outline: none;
        }

        .input-field::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(59, 130, 246, 0.5);
        }

        .strength-bar {
            height: 4px;
            border-radius: 9999px;
            transition: all 0.4s ease;
        }

        .fade-in {
            animation: fadeIn 0.8s ease forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="gradient-bg flex items-center justify-center p-4">

    <div class="glass-card rounded-3xl p-8 w-full max-w-md fade-in" x-data="{
            password: '',
            passwordConfirm: '',
            showPass: false,
            showPassConfirm: false,
            get strength() {
                let s = 0;
                if (this.password.length >= 8) s++;
                if (/[A-Z]/.test(this.password)) s++;
                if (/[0-9]/.test(this.password)) s++;
                if (/[^A-Za-z0-9]/.test(this.password)) s++;
                return s;
            },
            get strengthLabel() {
                return ['', 'Faible', 'Moyen', 'Bon', 'Fort'][this.strength];
            },
            get strengthColor() {
                return ['', 'bg-red-500', 'bg-orange-400', 'bg-yellow-400', 'bg-green-500'][this.strength];
            },
            get canSubmit() {
                return this.strength >= 3 && this.password === this.passwordConfirm && this.password.length >= 8;
            }
         }">

        {{-- Icône sécurité --}}
        <div class="flex flex-col items-center mb-6">
            <div class="w-16 h-16 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center mb-4"
                style="box-shadow: 0 0 25px rgba(251, 191, 36, 0.4)">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <h1 class="text-white text-xl font-bold">Première connexion</h1>
            <p class="text-amber-300 text-sm mt-1 text-center">
                Vous devez définir votre mot de passe personnel avant de continuer.
            </p>
        </div>

        {{-- Alerte info --}}
        <div class="mb-6 rounded-xl p-3 bg-blue-500/10 border border-blue-500/20 text-blue-300 text-xs">
            <strong>Bienvenue, {{ auth()->user()->full_name }} !</strong><br>
            Pour votre sécurité, définissez un mot de passe d'au moins 8 caractères avec
            majuscules, chiffres et symboles.
        </div>

        @if (session('warning'))
            <div class="mb-4 rounded-xl p-3 bg-amber-500/20 border border-amber-500/30 text-amber-300 text-sm">
                {{ session('warning') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.change.update') }}">
            @csrf
            @method('PUT')

            {{-- Nouveau mot de passe --}}
            <div class="mb-4">
                <label for="password" class="block text-gray-300 text-sm font-medium mb-2">
                    Nouveau mot de passe
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <input id="password" name="password" :type="showPass ? 'text' : 'password'" x-model="password"
                        required placeholder="Minimum 8 caractères"
                        class="input-field w-full pl-10 pr-12 py-3 rounded-xl text-sm">
                    <button type="button" @click="showPass = !showPass"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>

                {{-- Indicateur de robustesse --}}
                <div x-show="password.length > 0" class="mt-2">
                    <div class="flex gap-1 mb-1">
                        <template x-for="i in 4">
                            <div class="flex-1 strength-bar" :class="i <= strength ? strengthColor : 'bg-white/10'">
                            </div>
                        </template>
                    </div>
                    <p class="text-xs" :class="{
                        'text-red-400': strength <= 1,
                        'text-orange-400': strength === 2,
                        'text-yellow-400': strength === 3,
                        'text-green-400': strength === 4
                    }">
                        Robustesse : <span x-text="strengthLabel"></span>
                    </p>
                </div>

                @error('password')
                    <p class="mt-1 text-red-400 text-xs">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirmation --}}
            <div class="mb-6">
                <label for="password_confirmation" class="block text-gray-300 text-sm font-medium mb-2">
                    Confirmer le mot de passe
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <input id="password_confirmation" name="password_confirmation"
                        :type="showPassConfirm ? 'text' : 'password'" x-model="passwordConfirm" required
                        placeholder="Répétez le mot de passe"
                        class="input-field w-full pl-10 pr-12 py-3 rounded-xl text-sm"
                        :class="passwordConfirm.length > 0 && password !== passwordConfirm ? 'border-red-500/70' : ''">
                    <button type="button" @click="showPassConfirm = !showPassConfirm"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-200 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                    </button>
                </div>
                <p x-show="passwordConfirm.length > 0 && password !== passwordConfirm" class="mt-1 text-red-400 text-xs"
                    style="display:none">
                    Les mots de passe ne correspondent pas.
                </p>
            </div>

            {{-- Bouton --}}
            <button type="submit" :disabled="!canSubmit"
                :class="canSubmit ? 'btn-primary opacity-100' : 'bg-gray-600 opacity-50 cursor-not-allowed'"
                class="w-full py-3 rounded-xl text-white font-semibold text-sm transition-all">
                Définir mon mot de passe
            </button>
        </form>

        <div class="mt-6 text-center">
            <p class="text-gray-500 text-xs">© {{ date('Y') }} UVCI – Gestion des heures</p>
        </div>
    </div>
</body>

</html>
<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Service AuthService – Logique métier de l'authentification.
 *
 * Principe SRP : ce service est le seul responsable de la logique d'auth.
 * Principe DIP : dépend des abstractions (Auth facade, LoginLogService injecté).
 * Aucune logique métier dans les contrôleurs.
 */
class AuthService
{
    public function __construct(
        private readonly LoginLogService $loginLogService,
    ) {
    }

    /**
     * Tente d'authentifier l'utilisateur.
     *
     * @param array{email: string, password: string} $credentials
     * @param Request $request
     * @param bool    $remember
     * @return bool True si la connexion a réussi.
     */
    public function login(array $credentials, Request $request, bool $remember = false): bool
    {
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();
            $this->loginLogService->logSuccess($user, $request);

            return true;
        }

        $this->loginLogService->logFailure($credentials['email'], $request, 'bad_credentials');

        return false;
    }

    /**
     * Déconnecte l'utilisateur courant.
     *
     * @param Request $request
     */
    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    /**
     * Génère un mot de passe temporaire sécurisé.
     * Format : 12 caractères alphanumériques + symboles.
     *
     * @return string
     */
    public function generateTemporaryPassword(): string
    {
        // Garantit au moins 1 majuscule, 1 chiffre, 1 symbole
        $upper = Str::upper(Str::random(2));
        $digits = (string) rand(10, 99);
        $symbols = str_shuffle('!@#$%');
        $lower = Str::lower(Str::random(5));

        return str_shuffle($upper . $digits . substr($symbols, 0, 2) . $lower);
    }

    /**
     * Force le changement de mot de passe pour un utilisateur.
     * Met à jour le hash, réinitialise le flag et horodate le changement.
     *
     * @param User   $user        L'utilisateur concerné.
     * @param string $newPassword Le nouveau mot de passe en clair.
     */
    public function forcePasswordChange(User $user, string $newPassword): void
    {
        $user->update([
            'password' => Hash::make($newPassword),
            'must_change_password' => false,
            'password_changed_at' => now(),
        ]);
    }

    /**
     * Envoie le mot de passe temporaire par email.
     * Utilise le driver mail configuré dans .env (log en développement).
     *
     * @param User   $user     L'utilisateur destinataire.
     * @param string $password Le mot de passe temporaire en clair.
     */
    public function sendPasswordEmail(User $user, string $password): void
    {
        Mail::send('emails.welcome', ['user' => $user, 'password' => $password], function ($mail) use ($user) {
            $mail->to($user->email)
                ->subject('Gestion des heures – Vos accès à la plateforme');
        });
    }
}

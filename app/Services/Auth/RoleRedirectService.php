<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Redirect;

/**
 * Service RoleRedirectService – Redirection post-login selon le rôle.
 *
 * Design Pattern Strategy : chaque rôle a sa propre stratégie de redirection.
 * Principe OCP : ajouter un rôle = ajouter un case dans le match, sans modifier
 * la logique des autres rôles.
 */
class RoleRedirectService
{
    /**
     * Retourne la réponse de redirection appropriée après connexion.
     *
     * @param User $user L'utilisateur authentifié.
     * @return RedirectResponse
     */
    public function redirectAfterLogin(User $user): RedirectResponse
    {
        // Si l'utilisateur doit changer son mot de passe, on le force
        if ($user->must_change_password) {
            return Redirect::route('password.change');
        }

        return match ($user->role) {
            User::ROLE_ADMIN     => Redirect::route('admin.dashboard'),
            User::ROLE_SECRETARY, User::ROLE_DIRECTOR, User::ROLE_ACCOUNTANT => Redirect::route('secretary.dashboard'),
            User::ROLE_TEACHER   => Redirect::route('teacher.dashboard'),
            default              => Redirect::route('dashboard'),
        };
    }

    /**
     * Retourne le nom de la route du dashboard selon le rôle.
     * Utile pour les liens et les vérifications sans redirection HTTP.
     *
     * @param User $user
     * @return string
     */
    public function getDashboardRoute(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN     => 'admin.dashboard',
            User::ROLE_SECRETARY, User::ROLE_DIRECTOR, User::ROLE_ACCOUNTANT => 'secretary.dashboard',
            User::ROLE_TEACHER   => 'teacher.dashboard',
            default              => 'dashboard',
        };
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Services\Auth\AuthService;
use App\Services\Auth\LoginLogService;
use App\Services\Auth\RoleRedirectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur AuthenticatedSessionController – Gestion des sessions utilisateur.
 *
 * Principe SRP : ce contrôleur orchestre uniquement, il ne contient aucune
 * logique métier (déléguée à AuthService et RoleRedirectService).
 * Principe DIP : dépend des abstractions injectées via le constructeur.
 */
class AuthenticatedSessionController extends Controller
{
    public function __construct(
        private readonly AuthService         $authService,
        private readonly LoginLogService     $loginLogService,
        private readonly RoleRedirectService $roleRedirectService,
    ) {}

    /**
     * Affiche la page de connexion.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Traite la requête de connexion.
     *
     * La validation et le rate limiting sont gérés par LoginRequest (Breeze).
     * La logique métier (auth + log) est déléguée à AuthService.
     * La redirection est déléguée à RoleRedirectService.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Authentification via Breeze (rate limiting inclus)
        $request->authenticate();
        $request->session()->regenerate();

        /** @var User $user */
        $user = $request->user();

        // Log de la connexion réussie
        $this->loginLogService->logSuccess($user, $request);

        // Redirection selon le rôle (et forçage mdp si nécessaire)
        return $this->roleRedirectService->redirectAfterLogin($user);
    }

    /**
     * Déconnecte l'utilisateur et invalide la session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $this->authService->logout($request);

        return redirect()->route('login');
    }
}

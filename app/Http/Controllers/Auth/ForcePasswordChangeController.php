<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Models\User;
use App\Services\Auth\AuthService;
use App\Services\Auth\RoleRedirectService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur ForcePasswordChangeController – Changement obligatoire de mot de passe.
 *
 * Déclenché à la première connexion ou après réinitialisation admin.
 * Principe SRP : responsabilité unique = gérer le flux de changement forcé.
 */
class ForcePasswordChangeController extends Controller
{
    public function __construct(
        private readonly AuthService         $authService,
        private readonly RoleRedirectService $roleRedirectService,
    ) {}

    /**
     * Affiche le formulaire de changement de mot de passe obligatoire.
     */
    public function show(): View
    {
        return view('auth.force-password-change');
    }

    /**
     * Traite le nouveau mot de passe et redirige vers le dashboard du rôle.
     */
    public function update(ChangePasswordRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        // Délégation de la logique métier au service
        $this->authService->forcePasswordChange($user, $request->validated('password'));

        return $this->roleRedirectService->redirectAfterLogin($user)
                    ->with('success', 'Votre mot de passe a été défini avec succès. Bienvenue !');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware ForcePasswordChange – Changement de mot de passe obligatoire.
 *
 * Redirige vers la page de changement de mdp si l'utilisateur se connecte
 * pour la première fois ou si un admin a réinitialisé son mot de passe.
 *
 * Routes exclues : logout, password.change et password.change.update
 * (pour éviter une boucle infinie de redirections).
 */
class ForcePasswordChange
{
    /**
     * Routes exclues du forçage (noms de routes Laravel).
     *
     * @var list<string>
     */
    private const EXCLUDED_ROUTES = [
        'logout',
        'password.change',
        'password.change.update',
        'password.request',
        'password.email',
        'password.reset',
        'password.update',
    ];

    /**
     * Traite la requête entrante.
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Si l'utilisateur n'est pas connecté, on laisse passer
        if (! auth()->check()) {
            return $next($request);
        }

        // Si la route courante est exclue, on laisse passer
        $currentRoute = $request->route()?->getName();
        if ($currentRoute && in_array($currentRoute, self::EXCLUDED_ROUTES, true)) {
            return $next($request);
        }

        // Si le changement de mot de passe est obligatoire → redirection
        if (auth()->user()->must_change_password) {
            return redirect()->route('password.change')
                             ->with('warning', 'Vous devez définir votre mot de passe avant de continuer.');
        }

        return $next($request);
    }
}

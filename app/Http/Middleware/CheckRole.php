<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware CheckRole – Contrôle d'accès par rôle.
 *
 * Usage dans les routes :
 *   Route::middleware('role:admin')
 *   Route::middleware('role:admin,secretary')  ← plusieurs rôles acceptés
 *
 * Principe SRP : ce middleware ne fait que vérifier le rôle.
 * Principe OCP : ajout d'un rôle = ajout d'une constante dans User, sans modifier ce middleware.
 */
class CheckRole
{
    /**
     * Traite la requête entrante.
     *
     * @param Request $request
     * @param Closure $next
     * @param string  ...$roles  Rôles autorisés (variadic : on peut en passer plusieurs)
     * @return Response
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Vérifier que l'utilisateur est authentifié
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        /** @var User $user */
        $user = auth()->user();

        // 2. Vérifier que le rôle de l'utilisateur fait partie des rôles autorisés
        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Accès non autorisé. Vous n\'avez pas les permissions requises.');
        }

        return $next($request);
    }
}

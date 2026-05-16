<?php

namespace App\Services\Auth;

use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Service LoginLogService – Audit des tentatives de connexion.
 *
 * Principe SRP : responsabilité unique = enregistrer les logs de connexion.
 * Découplé du contrôleur et d'AuthService pour faciliter les tests unitaires.
 */
class LoginLogService
{
    /**
     * Enregistre une connexion réussie.
     *
     * @param User    $user    L'utilisateur qui s'est connecté.
     * @param Request $request La requête HTTP courante.
     */
    public function logSuccess(User $user, Request $request): void
    {
        LoginLog::create([
            'user_id'    => $user->id,
            'email'      => $user->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'success'    => true,
            'failed_reason' => null,
        ]);
    }

    /**
     * Enregistre une tentative de connexion échouée.
     *
     * @param string  $email   L'email saisi par l'utilisateur.
     * @param Request $request La requête HTTP courante.
     * @param string  $reason  La raison de l'échec ('bad_credentials', 'throttle', etc.).
     */
    public function logFailure(string $email, Request $request, string $reason = 'bad_credentials'): void
    {
        // Tenter de retrouver l'utilisateur pour lier le log
        $user = User::where('email', $email)->first();

        LoginLog::create([
            'user_id'       => $user?->id,
            'email'         => $email,
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
            'success'       => false,
            'failed_reason' => $reason,
        ]);
    }

    /**
     * Retourne les N derniers logs pour un utilisateur donné.
     *
     * @param User $user
     * @param int  $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRecentLogs(User $user, int $limit = 10)
    {
        return $user->loginLogs()
                    ->latest('created_at')
                    ->limit($limit)
                    ->get();
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle LoginLog – Audit des connexions.
 *
 * Respecte le principe SRP (Single Responsibility) :
 * ce modèle ne fait que représenter un enregistrement de log de connexion.
 *
 * @property int         $id
 * @property int|null    $user_id
 * @property string      $email
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property bool        $success
 * @property string|null $failed_reason
 * @property \Carbon\Carbon $created_at
 */
class LoginLog extends Model
{
    /**
     * Pas de updated_at sur un log.
     */
    public $timestamps = false;

    /**
     * Champs assignables en masse.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'email',
        'ip_address',
        'user_agent',
        'success',
        'failed_reason',
        'created_at',
    ];

    /**
     * Casts automatiques.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'success'    => 'boolean',
        'created_at' => 'datetime',
    ];

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    /**
     * Utilisateur associé à la tentative (nullable si email inconnu).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

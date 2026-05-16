<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Modèle User – Utilisateur du système Gestion des heures.
 *
 * Étend le modèle Authenticatable de Laravel avec les champs métier :
 * rôle, identité, grade, statut, département, taux horaire.
 *
 * Design Pattern : Value Object implicite pour les constantes de rôle.
 * Principe SOLID : Open/Closed – les helpers de rôle permettent d'ajouter
 * un rôle sans modifier la logique existante.
 *
 * @property int         $id
 * @property string      $name
 * @property string      $email
 * @property string      $role           admin | secretary | teacher
 * @property string|null $first_name
 * @property string|null $last_name
 * @property string|null $grade          Assistant | Maître-Assistant | Professeur
 * @property string|null $status         Permanent | Vacataire
 * @property string|null $department
 * @property float|null  $hourly_rate
 * @property bool        $must_change_password
 * @property \Carbon\Carbon|null $password_changed_at
 * @property \Carbon\Carbon|null $email_verified_at
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    // -------------------------------------------------------------------------
    // Constantes de rôle (évite les magic strings dans le code)
    // -------------------------------------------------------------------------

    /** Administrateur : accès complet, configuration système. */
    public const ROLE_ADMIN = 'admin';

    /** Secrétaire principal : gestion des enseignants, cours, activités, exports. */
    public const ROLE_SECRETARY = 'secretary';

    /** Enseignant : consultation personnelle uniquement. */
    public const ROLE_TEACHER = 'teacher';

    /** Directeur : supervision et validation haute. */
    public const ROLE_DIRECTOR = 'director';

    /** Comptable : gestion des paiements et taux. */
    public const ROLE_ACCOUNTANT = 'accountant';

    /** Tous les rôles disponibles (utile pour la validation). */
    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_SECRETARY,
        self::ROLE_TEACHER,
        self::ROLE_DIRECTOR,
        self::ROLE_ACCOUNTANT
    ];

    // -------------------------------------------------------------------------
    // Configuration Eloquent
    // -------------------------------------------------------------------------

    /**
     * Champs assignables en masse.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'first_name',
        'last_name',
        'grade',
        'status',
        'department',
        'hourly_rate',
        'must_change_password',
        'password_changed_at',
    ];

    /**
     * Attributs cachés à la sérialisation JSON.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts automatiques des attributs.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'password_changed_at' => 'datetime',
            'hourly_rate' => 'decimal:2',
        ];
    }

    // -------------------------------------------------------------------------
    // Accessors (Getters calculés)
    // -------------------------------------------------------------------------

    /**
     * Retourne le nom complet de l'utilisateur (prénom + nom).
     * Fallback sur le champ 'name' de Breeze si non défini.
     */
    public function getFullNameAttribute(): string
    {
        if ($this->first_name && $this->last_name) {
            return trim("{$this->first_name} {$this->last_name}");
        }

        return $this->name ?? '';
    }

    /**
     * Retourne les initiales pour l'avatar (ex: "AG" pour Aristide).
     */
    public function getInitialsAttribute(): string
    {
        $full = $this->full_name;
        if (empty($full)) {
            return '?';
        }

        $parts = explode(' ', $full);

        return mb_strtoupper(
            mb_substr($parts[0], 0, 1) . (isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '')
        );
    }

    // -------------------------------------------------------------------------
    // Scopes (Filtres réutilisables)
    // -------------------------------------------------------------------------

    /**
     * Scope pour récupérer uniquement les enseignants.
     */
    public function scopeTeachers($query)
    {
        return $query->where('role', self::ROLE_TEACHER);
    }

    // -------------------------------------------------------------------------
    // Helpers de rôle (SRP : centralise la vérification de rôle ici)
    // -------------------------------------------------------------------------

    /**
     * Vérifie si l'utilisateur est administrateur.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Vérifie si l'utilisateur est secrétaire principal.
     */
    public function isSecretary(): bool
    {
        return $this->role === self::ROLE_SECRETARY;
    }

    /**
     * Vérifie si l'utilisateur est enseignant.
     */
    public function isTeacher(): bool
    {
        return $this->role === self::ROLE_TEACHER;
    }

    /**
     * Vérifie si l'utilisateur possède l'un des rôles donnés.
     *
     * @param string ...$roles
     */
    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Retourne le libellé français du rôle pour l'affichage.
     */
    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrateur',
            self::ROLE_SECRETARY => 'Secrétaire principal',
            self::ROLE_TEACHER => 'Enseignant',
            self::ROLE_DIRECTOR => 'Directeur',
            self::ROLE_ACCOUNTANT => 'Comptable',
            default => ucfirst($this->role),
        };
    }

    // -------------------------------------------------------------------------
    // Relations
    // -------------------------------------------------------------------------

    /**
     * Logs de connexion de cet utilisateur.
     */
    public function loginLogs(): HasMany
    {
        return $this->hasMany(LoginLog::class);
    }

    /**
     * Activités pédagogiques liées à cet enseignant.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class, 'teacher_id');
    }

    /**
     * Calcule le total des heures validées de cet enseignant.
     */
    public function getTotalValidatedHoursAttribute(): float
    {
        return (float) $this->activities()->where('status', 'validated')->sum('hours');
    }

    /**
     * Calcule le nombre d'heures complémentaires par rapport au seuil paramétré.
     */
    public function getComplimentaryHoursAttribute(): float
    {
        $threshold = (float) \App\Models\AppSetting::get('complementary_hours_threshold', 192);
        $total = $this->total_validated_hours;

        return $total > $threshold ? $total - $threshold : 0.0;
    }
}

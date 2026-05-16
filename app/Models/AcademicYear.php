<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle AcademicYear – Année académique.
 *
 * @property int         $id
 * @property string      $label       Ex: "2025-2026"
 * @property string      $start_date
 * @property string      $end_date
 * @property bool        $is_active
 * @property bool        $is_archived
 * @property \Carbon\Carbon $created_at
 */
class AcademicYear extends Model
{
    protected $fillable = ['label', 'start_date', 'end_date', 'is_active', 'is_archived'];

    protected $casts = [
        'is_active'   => 'boolean',
        'is_archived' => 'boolean',
        'start_date'  => 'date',
        'end_date'    => 'date',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    /** Historique des taux horaires de cette année. */
    public function hourlyRates(): HasMany
    {
        return $this->hasMany(HourlyRateHistory::class);
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    /** Retourne uniquement l'année active. */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /** Retourne les années non archivées. */
    public function scopeNotArchived($query)
    {
        return $query->where('is_archived', false);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /** Retourne l'année académique active ou null. */
    public static function getActive(): ?self
    {
        return self::where('is_active', true)->first();
    }

    /** Badge HTML du statut. */
    public function getStatusBadgeAttribute(): string
    {
        if ($this->is_active) {
            return '<span class="badge-active">Active</span>';
        }
        if ($this->is_archived) {
            return '<span class="badge-archived">Archivée</span>';
        }
        return '<span class="badge-inactive">Inactive</span>';
    }
}

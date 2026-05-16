<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle HourlyRateHistory – Taux horaire par grade et par année.
 *
 * @property int    $id
 * @property int    $academic_year_id
 * @property string $grade   Assistant | Maître-Assistant | Professeur | Vacataire
 * @property float  $rate
 */
class HourlyRateHistory extends Model
{
    /** Grades disponibles (DRY : centralisé ici). */
    public const GRADES = ['Assistant', 'Maître-Assistant', 'Professeur', 'Vacataire'];

    /** Nom explicite car Eloquent pluralise en hourly_rate_histories. */
    protected $table = 'hourly_rates_history';

    protected $fillable = ['academic_year_id', 'grade', 'rate'];

    protected $casts = ['rate' => 'decimal:2'];

    // ── Relations ─────────────────────────────────────────────────────────

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    // ── Helpers ───────────────────────────────────────────────────────────

    /**
     * Retourne le taux d'un grade pour une année donnée (ou l'année active).
     *
     * @param string $grade
     * @param int|null $academicYearId  null = année active
     */
    public static function getRateForGrade(string $grade, ?int $academicYearId = null): float
    {
        $yearId = $academicYearId ?? AcademicYear::getActive()?->id;

        if (! $yearId) {
            return 0.0;
        }

        return (float) self::where('academic_year_id', $yearId)
                           ->where('grade', $grade)
                           ->value('rate') ?? 0.0;
    }
}

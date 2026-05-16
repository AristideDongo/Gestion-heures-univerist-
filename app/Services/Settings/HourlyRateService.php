<?php

namespace App\Services\Settings;

use App\Models\AcademicYear;
use App\Models\HourlyRateHistory;
use Illuminate\Database\Eloquent\Collection;

/**
 * Service HourlyRateService – Gestion des taux horaires par grade.
 *
 * Principe SRP : responsabilité unique = gestion des taux.
 * Principe DRY : la logique d'upsert est centralisée ici.
 */
class HourlyRateService
{
    /**
     * Crée ou met à jour le taux pour un grade dans une année donnée.
     * (upsert sur academic_year_id + grade)
     *
     * @param array{academic_year_id: int, grade: string, rate: float} $data
     */
    public function upsert(array $data): HourlyRateHistory
    {
        return HourlyRateHistory::updateOrCreate(
            [
                'academic_year_id' => $data['academic_year_id'],
                'grade'            => $data['grade'],
            ],
            ['rate' => $data['rate']]
        );
    }

    /**
     * Retourne tous les taux pour une année académique.
     *
     * @param int $academicYearId
     * @return Collection
     */
    public function getByYear(int $academicYearId): Collection
    {
        return HourlyRateHistory::where('academic_year_id', $academicYearId)
                                ->orderBy('grade')
                                ->get();
    }

    /**
     * Retourne les taux groupés par grade pour affichage rapide.
     * Ex: ['Assistant' => 5000.0, 'Maître-Assistant' => 7500.0, ...]
     *
     * @param int $academicYearId
     * @return array<string, float>
     */
    public function getGroupedByGrade(int $academicYearId): array
    {
        return HourlyRateHistory::where('academic_year_id', $academicYearId)
                                ->pluck('rate', 'grade')
                                ->toArray();
    }

    /**
     * Copie les taux d'une année source vers une année cible.
     * Utile lors de la création d'une nouvelle année.
     *
     * @param int $fromYearId
     * @param int $toYearId
     */
    public function copyFromYear(int $fromYearId, int $toYearId): void
    {
        $rates = $this->getByYear($fromYearId);

        foreach ($rates as $rate) {
            $this->upsert([
                'academic_year_id' => $toYearId,
                'grade'            => $rate->grade,
                'rate'             => $rate->rate,
            ]);
        }
    }
}

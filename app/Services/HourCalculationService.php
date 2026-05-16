<?php

namespace App\Services;

/**
 * Service HourCalculationService – Calcul automatique des heures selon les règles.
 */
class HourCalculationService
{
    /**
     * Calcule le volume horaire pour une ressource.
     * Formule : heures = coefficient * nombre_de_sequences
     *
     * @param int  $complexityLevel (1, 2, 3)
     * @param bool $isUpdate (true si mise à jour, false si création)
     * @param int  $sequenceCount Nombre total de séquences dans le cours
     * @return float
     */
    public static function calculate(int $complexityLevel, bool $isUpdate, int $sequenceCount): float
    {
        $coefficient = 0.0;

        if ($isUpdate) {
            $coefficient = match ($complexityLevel) {
                1 => 0.2,
                2 => 0.375,
                3 => 0.75,
                default => 0.0,
            };
        } else {
            $coefficient = match ($complexityLevel) {
                1 => 0.4,
                2 => 0.75,
                3 => 1.5,
                default => 0.0,
            };
        }

        return $coefficient * $sequenceCount;
    }
}

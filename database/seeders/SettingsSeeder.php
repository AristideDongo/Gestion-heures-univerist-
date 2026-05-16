<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\HourlyRateHistory;
use Illuminate\Database\Seeder;

/**
 * Seeder SettingsSeeder – Données de démo pour le Feature 07.
 *
 * Crée 2 années académiques (une active, une inactive) avec taux horaires.
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        // ── Année précédente (inactive) ──────────────────────────────────────
        $prev = AcademicYear::updateOrCreate(
            ['label' => '2024-2025'],
            [
                'start_date'  => '2024-10-01',
                'end_date'    => '2025-06-30',
                'is_active'   => false,
                'is_archived' => false,
            ]
        );

        // Taux de l'année précédente
        $prevRates = [
            'Assistant'       => 4500,
            'Maître-Assistant' => 6000,
            'Professeur'      => 8000,
            'Vacataire'       => 3500,
        ];
        foreach ($prevRates as $grade => $rate) {
            HourlyRateHistory::updateOrCreate(
                ['academic_year_id' => $prev->id, 'grade' => $grade],
                ['rate' => $rate]
            );
        }

        // ── Année courante (active) ──────────────────────────────────────────
        $current = AcademicYear::updateOrCreate(
            ['label' => '2025-2026'],
            [
                'start_date'  => '2025-10-01',
                'end_date'    => '2026-06-30',
                'is_active'   => true,
                'is_archived' => false,
            ]
        );

        // Désactiver toutes les autres au cas où
        AcademicYear::where('id', '!=', $current->id)->update(['is_active' => false]);

        // Taux de l'année courante
        $currentRates = [
            'Assistant'       => 5000,
            'Maître-Assistant' => 7500,
            'Professeur'      => 10000,
            'Vacataire'       => 4000,
        ];
        foreach ($currentRates as $grade => $rate) {
            HourlyRateHistory::updateOrCreate(
                ['academic_year_id' => $current->id, 'grade' => $grade],
                ['rate' => $rate]
            );
        }

        $this->command->info('✅ Données de paramétrage (années + taux) créées.');
    }
}

<?php

namespace App\Services\Settings;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Service AcademicYearService – Gestion des années académiques.
 *
 * Principe SRP : toute la logique métier des années est centralisée ici.
 * Principe OCP : on peut étendre sans modifier (ex: hook d'événement).
 */
class AcademicYearService
{
    /**
     * Crée une nouvelle année académique.
     *
     * @param array{label: string, start_date: string, end_date: string} $data
     */
    public function create(array $data): AcademicYear
    {
        return AcademicYear::create([
            'label'       => $data['label'],
            'start_date'  => $data['start_date'],
            'end_date'    => $data['end_date'],
            'is_active'   => false,
            'is_archived' => false,
        ]);
    }

    /**
     * Active une année et désactive toutes les autres.
     * Utilise une transaction pour garantir l'intégrité (une seule active).
     *
     * @param AcademicYear $year
     */
    public function activate(AcademicYear $year): void
    {
        DB::transaction(function () use ($year) {
            // Désactiver toutes les années
            AcademicYear::query()->update(['is_active' => false]);

            // Activer uniquement celle-ci + désarchiver si nécessaire
            $year->update([
                'is_active'   => true,
                'is_archived' => false,
            ]);
        });
    }

    /**
     * Archive une année académique (ne peut pas archiver l'année active).
     *
     * @param AcademicYear $year
     * @throws \RuntimeException
     */
    public function archive(AcademicYear $year): void
    {
        if ($year->is_active) {
            throw new \RuntimeException('Impossible d\'archiver l\'année active.');
        }

        $year->update(['is_archived' => true]);
    }

    /**
     * Retourne toutes les années triées par date de début décroissante.
     */
    public function getAll(): Collection
    {
        return AcademicYear::orderByDesc('start_date')->get();
    }

    /**
     * Génère automatiquement le label d'une année à partir des dates.
     * Ex: 2025-09-01 → "2025-2026"
     */
    public function generateLabel(string $startDate): string
    {
        $year = (int) substr($startDate, 0, 4);
        return "{$year}-" . ($year + 1);
    }
}

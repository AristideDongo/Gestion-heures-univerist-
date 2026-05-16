<?php

namespace App\Services\Settings;

use App\Models\AppSetting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

/**
 * Service AppSettingService – Gestion des paramètres globaux.
 *
 * Principe SRP : gestion centralisée des settings applicatifs.
 * Délègue le cache au modèle AppSetting.
 */
class AppSettingService
{
    /**
     * Retourne tous les settings pour l'affichage dans l'UI.
     * Groupés par 'group' pour un affichage en sections.
     *
     * @return array<string, \Illuminate\Support\Collection>
     */
    public function getGrouped(): array
    {
        return AppSetting::getAllCached()
                         ->groupBy('group')
                         ->toArray();
    }

    /**
     * Met à jour les paramètres généraux depuis le formulaire.
     *
     * @param array<string, mixed> $data
     * @param UploadedFile|null    $logo
     */
    public function updateGeneral(array $data, ?UploadedFile $logo = null): void
    {
        // Mise à jour des champs textuels
        foreach ([
            'university_name',
            'university_email',
            'teacher_grades',
            'teacher_statuses',
            'teacher_departments',
        ] as $key) {
            if (isset($data[$key])) {
                AppSetting::set($key, $data[$key]);
            }
        }

        // Mise à jour du seuil (champ numérique)
        if (isset($data['complementary_hours_threshold'])) {
            AppSetting::set(
                'complementary_hours_threshold',
                (int) $data['complementary_hours_threshold']
            );
        }

        // Upload du logo si fourni
        if ($logo) {
            $this->uploadLogo($logo);
        }
    }

    /**
     * Upload et stocke le logo de l'université.
     *
     * @param UploadedFile $file
     */
    private function uploadLogo(UploadedFile $file): void
    {
        // Supprimer l'ancien logo si existe
        $oldLogo = AppSetting::get('university_logo');
        if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        $path = $file->store('logos', 'public');
        AppSetting::set('university_logo', $path);
    }

    /**
     * Retourne le seuil d'heures complémentaires (défaut 192h).
     */
    public function getComplementaryThreshold(): int
    {
        return (int) AppSetting::get('complementary_hours_threshold', 192);
    }
}

<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Resource;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Service ActivityService – Gestion des activités pédagogiques et de leur validation.
 */
class ActivityService
{
    /**
     * Retourne la liste paginée des activités avec filtres.
     *
     * @param int|null    $teacherId
     * @param string|null $status (draft ou validated)
     * @param int         $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedActivities(?int $teacherId = null, ?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Activity::with(['teacher', 'resource.sequence.course'])->latest();

        if ($teacherId) {
            $query->where('teacher_id', $teacherId);
        }

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Attribue une ressource à un enseignant (crée une activité en brouillon).
     *
     * @param array $data (teacher_id, resource_id)
     * @return Activity
     */
    public function createActivity(array $data): Activity
    {
        $resource = Resource::findOrFail($data['resource_id']);

        return Activity::create([
            'teacher_id'  => $data['teacher_id'],
            'resource_id' => $data['resource_id'],
            'hours'       => $resource->hours_calculated, // Hérite de la ressource
            'status'      => 'draft',
        ]);
    }

    /**
     * Valide une activité.
     *
     * @param Activity $activity
     * @return Activity
     */
    public function validateActivity(Activity $activity): Activity
    {
        if ($activity->status === 'draft') {
            $activity->update(['status' => 'validated']);
        }

        return $activity;
    }

    /**
     * Supprime une activité si elle n'est pas validée.
     *
     * @param Activity $activity
     * @return bool|null
     * @throws \Exception
     */
    public function deleteActivity(Activity $activity): ?bool
    {
        if ($activity->status === 'validated') {
            throw new \Exception("Impossible de supprimer une activité déjà validée.");
        }

        return $activity->delete();
    }
}

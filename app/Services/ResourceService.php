<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\Sequence;

/**
 * Service ResourceService – Gestion des séquences et des ressources.
 */
class ResourceService
{
    /**
     * Crée une séquence pour un cours.
     *
     * @param array $data
     * @return Sequence
     */
    public function createSequence(array $data): Sequence
    {
        return Sequence::create([
            'course_id' => $data['course_id'],
            'title'     => $data['title'],
            'order'     => $data['order'] ?? 0,
        ]);
    }

    /**
     * Met à jour une séquence.
     *
     * @param Sequence $sequence
     * @param array    $data
     * @return Sequence
     */
    public function updateSequence(Sequence $sequence, array $data): Sequence
    {
        $sequence->update([
            'title' => $data['title'],
            'order' => $data['order'] ?? $sequence->order,
        ]);

        return $sequence;
    }

    /**
     * Crée une ressource.
     * Le calcul des heures est effectué automatiquement par le modèle.
     *
     * @param array $data
     * @return Resource
     */
    public function createResource(array $data): Resource
    {
        $complexityLevel = (int) $data['complexity_level'];
        $isUpdate = filter_var($data['is_update'] ?? false, FILTER_VALIDATE_BOOLEAN);

        return Resource::create([
            'sequence_id'      => $data['sequence_id'],
            'type'             => $data['type'],
            'complexity_level' => $complexityLevel,
            'is_update'        => $isUpdate,
            // 'hours_calculated' sera rempli automatiquement par l'événement saving du modèle Resource
        ]);
    }

    /**
     * Met à jour une ressource.
     * Le calcul des heures est recalculé automatiquement par le modèle.
     *
     * @param Resource $resource
     * @param array    $data
     * @return Resource
     */
    public function updateResource(Resource $resource, array $data): Resource
    {
        $complexityLevel = (int) $data['complexity_level'];
        $isUpdate = filter_var($data['is_update'] ?? false, FILTER_VALIDATE_BOOLEAN);

        $resource->update([
            'type'             => $data['type'],
            'complexity_level' => $complexityLevel,
            'is_update'        => $isUpdate,
        ]);

        return $resource;
    }

    /**
     * Supprime une ressource.
     */
    public function deleteResource(Resource $resource): ?bool
    {
        return $resource->delete();
    }
    
    /**
     * Supprime une séquence.
     */
    public function deleteSequence(Sequence $sequence): ?bool
    {
        return $sequence->delete();
    }
}

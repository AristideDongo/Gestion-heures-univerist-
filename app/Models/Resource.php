<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Resource – Ressource pédagogique numérique.
 */
class Resource extends Model
{
    use HasFactory;

    public const TYPES = ['contenu', 'video', 'quiz', 'interactif', 'evaluation'];

    protected $fillable = [
        'sequence_id',
        'type',
        'complexity_level',
        'is_update',
        'hours_calculated',
    ];

    protected $casts = [
        'is_update' => 'boolean',
        'hours_calculated' => 'decimal:2',
    ];

    /**
     * Une ressource appartient à une séquence.
     */
    public function sequence(): BelongsTo
    {
        return $this->belongsTo(Sequence::class);
    }

    /**
     * Une ressource peut être associée à plusieurs activités (souvent une, mais on gère en hasMany pour la flexibilité).
     */
    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    /**
     * Booted method to handle model events.
     */
    protected static function booted(): void
    {
        static::saving(function (Resource $resource) {
            // Retrieve sequence count from the parent course
            if ($resource->sequence && $resource->sequence->course) {
                $sequenceCount = $resource->sequence->course->sequences()->count();
            } else {
                // S'il n'est pas encore lié ou qu'on n'a pas accès au cours, on suppose 1
                // Normalement cela n'arrive pas car la séquence doit exister
                $sequenceCount = 1;
            }

            // Calculate hours automatically
            $resource->hours_calculated = \App\Services\HourCalculationService::calculate(
                $resource->complexity_level,
                $resource->is_update,
                $sequenceCount
            );
        });

        // Mettre à jour les activités "draft" si la ressource est modifiée
        static::updated(function (Resource $resource) {
            if ($resource->wasChanged('hours_calculated')) {
                $resource->activities()->where('status', 'draft')->update([
                    'hours' => $resource->hours_calculated,
                ]);
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Sequence – Séquence pédagogique d'un cours.
 */
class Sequence extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'order',
    ];

    /**
     * Une séquence appartient à un cours.
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Une séquence possède plusieurs ressources.
     */
    public function resources(): HasMany
    {
        return $this->hasMany(Resource::class);
    }

    /**
     * Booted method to handle model events.
     */
    protected static function booted(): void
    {
        $recalculateResources = function (Sequence $sequence) {
            if ($sequence->course) {
                // Pour chaque ressource de chaque séquence du cours, on force une sauvegarde
                // afin de déclencher le calcul (qui dépend du nombre total de séquences)
                $sequence->course->sequences()->with('resources')->get()->each(function ($seq) {
                    $seq->resources->each(function ($resource) {
                        // On déclenche le saving()
                        $resource->save();
                    });
                });
            }
        };

        static::created($recalculateResources);
        static::deleted($recalculateResources);
    }
}

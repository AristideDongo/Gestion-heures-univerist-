<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Activity – Activité pédagogique réalisée par un enseignant.
 */
class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'resource_id',
        'hours',
        'status',
    ];

    protected $casts = [
        'hours' => 'decimal:2',
    ];

    /**
     * Une activité est réalisée par un enseignant (utilisateur).
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Une activité est liée à une ressource numérique.
     */
    public function resource(): BelongsTo
    {
        return $this->belongsTo(Resource::class);
    }
}

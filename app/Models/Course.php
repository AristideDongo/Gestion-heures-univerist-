<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modèle Course – Cours enseignés.
 *
 * @property int    $id
 * @property string $title
 * @property string $program
 * @property string $level
 * @property int    $semester
 * @property int    $total_hours
 * @property int    $credits
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Course extends Model
{
    use HasFactory;

    public const LEVELS = ['L1', 'L2', 'L3', 'M1', 'M2'];
    public const SEMESTERS = [1, 2];

    protected $fillable = [
        'title',
        'program',
        'level',
        'semester',
        'total_hours',
        'credits',
    ];

    /**
     * Un cours possède plusieurs séquences.
     */
    public function sequences(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Sequence::class);
    }
}

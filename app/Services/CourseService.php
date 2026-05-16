<?php

namespace App\Services;

use App\Models\Course;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Service CourseService – Gestion métier des cours.
 */
class CourseService
{
    /**
     * Retourne la liste paginée des cours avec filtres.
     *
     * @param string|null $search
     * @param string|null $program
     * @param int|null    $semester
     * @param int         $perPage
     * @return LengthAwarePaginator
     */
    public function getPaginatedCourses(?string $search = null, ?string $program = null, ?int $semester = null, int $perPage = 15): LengthAwarePaginator
    {
        $query = Course::query()->latest();

        if ($search) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($program) {
            $query->where('program', $program);
        }

        if ($semester) {
            $query->where('semester', $semester);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Crée un nouveau cours.
     *
     * @param array $data
     * @return Course
     */
    public function createCourse(array $data): Course
    {
        return Course::create([
            'title'       => $data['title'],
            'program'     => $data['program'],
            'level'       => $data['level'],
            'semester'    => (int) $data['semester'],
            'total_hours' => (int) $data['total_hours'],
            'credits'     => (int) $data['credits'],
        ]);
    }

    /**
     * Met à jour un cours.
     *
     * @param Course $course
     * @param array  $data
     * @return Course
     */
    public function updateCourse(Course $course, array $data): Course
    {
        $course->update([
            'title'       => $data['title'],
            'program'     => $data['program'],
            'level'       => $data['level'],
            'semester'    => (int) $data['semester'],
            'total_hours' => (int) $data['total_hours'],
            'credits'     => (int) $data['credits'],
        ]);

        return $course;
    }

    /**
     * Supprime un cours.
     * La suppression en cascade (séquences) sera gérée ultérieurement,
     * soit via la base de données, soit par événements Eloquent.
     *
     * @param Course $course
     * @return bool|null
     */
    public function deleteCourse(Course $course): ?bool
    {
        return $course->delete();
    }
}

<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Services\CourseService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur CourseController (Shared).
 *
 * Gère les cours pour les rôles Admin et Secrétaire.
 */
class CourseController extends Controller
{
    public function __construct(
        private readonly CourseService $courseService
    ) {}

    /**
     * Affiche la liste des cours avec filtres.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $program = $request->query('program');
        $semester = $request->query('semester') ? (int) $request->query('semester') : null;

        $courses = $this->courseService->getPaginatedCourses($search, $program, $semester, 15);

        // Pour alimenter le dropdown des filtres de filières (valeurs uniques de la table)
        // Note: Dans une version plus avancée, cela pourrait venir d'une table Programs.
        $programs = Course::select('program')->distinct()->pluck('program');

        return view('shared.courses.index', compact('courses', 'search', 'program', 'semester', 'programs'));
    }

    /**
     * Affiche les détails d'un cours (séquences et ressources).
     */
    public function show(Course $course): View
    {
        $course->load('sequences.resources');
        return view('shared.courses.show', compact('course'));
    }

    /**
     * Enregistre un nouveau cours.
     */
    public function store(CourseRequest $request)
    {
        $this->courseService->createCourse($request->validated());

        return back()->with('success', 'Cours créé avec succès.');
    }

    /**
     * Met à jour un cours.
     */
    public function update(CourseRequest $request, Course $course)
    {
        $this->courseService->updateCourse($course, $request->validated());

        return back()->with('success', 'Cours mis à jour avec succès.');
    }

    /**
     * Supprime un cours.
     */
    public function destroy(Course $course)
    {
        try {
            $this->courseService->deleteCourse($course);
            return back()->with('success', 'Cours supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }
}

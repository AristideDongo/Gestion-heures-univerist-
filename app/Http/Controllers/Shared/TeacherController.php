<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\TeacherRequest;
use App\Models\AcademicYear;
use App\Models\AppSetting;
use App\Models\HourlyRateHistory;
use App\Models\User;
use App\Services\TeacherService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Contrôleur TeacherController (Shared).
 *
 * Ce contrôleur est utilisé à la fois par l'Admin et le Secrétaire principal.
 * Il délègue la logique métier au TeacherService.
 */
class TeacherController extends Controller
{
    public function __construct(
        private readonly TeacherService $teacherService
    ) {}

    /**
     * Affiche la liste des enseignants.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $grade = $request->query('grade');
        $status = $request->query('status');
        $department = $request->query('department');

        $teachers = $this->teacherService->getPaginatedTeachers($search, $grade, $status, $department, 10);
        
        $teacherGrades = AppSetting::getList('teacher_grades', AppSetting::DEFAULT_TEACHER_GRADES);
        $teacherStatuses = AppSetting::getList('teacher_statuses', AppSetting::DEFAULT_TEACHER_STATUSES);
        $teacherDepartments = AppSetting::getList('teacher_departments', AppSetting::DEFAULT_TEACHER_DEPARTMENTS);
        
        $activeYear = AcademicYear::getActive();
        $configuredRates = $activeYear
            ? HourlyRateHistory::where('academic_year_id', $activeYear->id)
                ->orderBy('rate')
                ->pluck('rate')
                ->map(fn ($rate) => (float) $rate)
                ->all()
            : [];
        $existingRates = User::teachers()
            ->whereNotNull('hourly_rate')
            ->pluck('hourly_rate')
            ->map(fn ($rate) => (float) $rate)
            ->all();
        $hourlyRateOptions = collect([...$configuredRates, ...$existingRates])
            ->unique()
            ->sort()
            ->values()
            ->all();

        return view('shared.teachers.index', compact(
            'teachers',
            'search',
            'grade',
            'status',
            'department',
            'teacherGrades',
            'teacherStatuses',
            'teacherDepartments',
            'hourlyRateOptions'
        ));
    }

    /**
     * Enregistre un nouvel enseignant.
     */
    public function store(TeacherRequest $request)
    {
        $result = $this->teacherService->createTeacher($request->validated());

        // On retourne avec un message flash contenant le mot de passe généré
        return back()->with('success', "Enseignant créé avec succès. Mot de passe par défaut : <strong>{$result['password']}</strong> (à communiquer à l'enseignant).");
    }

    /**
     * Met à jour un enseignant.
     */
    public function update(TeacherRequest $request, User $teacher)
    {
        // Sécurité : vérifier que c'est bien un enseignant
        if (! $teacher->isTeacher()) {
            abort(403, 'Cet utilisateur n\'est pas un enseignant.');
        }

        $this->teacherService->updateTeacher($teacher, $request->validated());

        return back()->with('success', 'Enseignant mis à jour avec succès.');
    }

    /**
     * Supprime un enseignant (Soft Delete).
     */
    public function destroy(User $teacher)
    {
        // Sécurité : vérifier que c'est bien un enseignant
        if (! $teacher->isTeacher()) {
            abort(403, 'Cet utilisateur n\'est pas un enseignant.');
        }

        try {
            $this->teacherService->deleteTeacher($teacher);
            return back()->with('success', 'Enseignant supprimé avec succès.');
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur lors de la suppression : ' . $e->getMessage());
        }
    }
}

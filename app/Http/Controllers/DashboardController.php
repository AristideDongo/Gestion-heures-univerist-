<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur DashboardController – Dashboards par rôle.
 *
 * Chaque méthode correspond à un rôle et retourne une vue dédiée.
 * La protection par rôle est assurée par le middleware 'role' dans les routes.
 */
class DashboardController extends Controller
{
    /**
     * Dashboard administrateur.
     */
    public function admin(): View
    {
        $stats = [
            'teachers_count' => \App\Models\User::teachers()->count(),
            'courses_count' => \App\Models\Course::count(),
            'activities_validated_count' => \App\Models\Activity::where('status', 'validated')->count(),
        ];

        // Group by grade for teachers
        $teachersByGrade = \App\Models\User::teachers()
            ->select('grade', \Illuminate\Support\Facades\DB::raw('count(*) as total'))
            ->groupBy('grade')
            ->pluck('total', 'grade');

        $recentLogins = \App\Models\LoginLog::with('user')->latest()->take(5)->get();

        return view('dashboards.admin', compact('stats', 'teachersByGrade', 'recentLogins'));
    }

    /**
     * Dashboard secrétaire principal.
     */
    public function secretary(): View
    {
        $teachers = \App\Models\User::teachers()->get();
        $threshold = (float) \App\Models\AppSetting::get('complimentary_hours_threshold', 192);

        $totalValidatedHours = 0;
        $totalComplimentaryHours = 0;

        foreach ($teachers as $teacher) {
            $validated = $teacher->total_validated_hours;
            $complimentary = $teacher->complimentary_hours;
            
            $totalValidatedHours += $validated;
            $totalComplimentaryHours += $complimentary;
        }

        $stats = [
            'total_validated_hours' => $totalValidatedHours,
            'total_complimentary_hours' => $totalComplimentaryHours,
            // Assuming all validated hours are to be paid.
            'hours_to_pay' => $totalValidatedHours,
        ];

        return view('dashboards.secretary', compact('teachers', 'stats', 'threshold'));
    }

    /**
     * Dashboard enseignant (espace personnel).
     */
    public function teacher(): View
    {
        $user = auth()->user();
        $activities = $user->activities()->with('resource.sequence.course')->latest()->get();
        $threshold = (float) \App\Models\AppSetting::get('complimentary_hours_threshold', 192);

        return view('dashboards.teacher', compact('user', 'activities', 'threshold'));
    }
}

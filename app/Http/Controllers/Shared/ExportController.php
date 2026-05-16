<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Activity;
use App\Models\AppSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TeacherActivitiesExport;
use App\Exports\GlobalActivitiesExport;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    /**
     * Export personnel pour l'enseignant connecté (PDF).
     */
    public function downloadMyRecap()
    {
        $user = auth()->user();
        return $this->generateTeacherPdf($user);
    }

    /**
     * Export PDF d'un enseignant spécifique (pour secrétaire/admin).
     */
    public function exportTeacherPdf(User $teacher)
    {
        return $this->generateTeacherPdf($teacher);
    }

    /**
     * Export Excel d'un enseignant spécifique.
     */
    public function exportTeacherExcel(User $teacher)
    {
        $fileName = 'recapitulatif_' . strtolower(str_replace(' ', '_', $teacher->full_name)) . '.xlsx';
        return Excel::download(new TeacherActivitiesExport($teacher), $fileName);
    }

    /**
     * Export global des activités (Excel).
     */
    public function exportGlobal(Request $request)
    {
        $fileName = 'etat_global_paiements_' . now()->format('Y-m-d') . '.xlsx';
        return Excel::download(new GlobalActivitiesExport(), $fileName);
    }

    /**
     * Logique commune pour la génération du PDF enseignant.
     */
    private function generateTeacherPdf(User $teacher)
    {
        $activities = $teacher->activities()
            ->with(['resource.sequence.course'])
            ->where('status', 'validated')
            ->get();
            
        $threshold = (float) AppSetting::get('complementary_hours_threshold', 192);
        $activeYear = \App\Models\AcademicYear::getActive();
        $academicYear = $activeYear ? $activeYear->label : AppSetting::get('current_academic_year', '2023-2024');

        $data = [
            'university_name' => AppSetting::get('university_name', 'UVCI'),
            'teacher' => $teacher,
            'activities' => $activities,
            'threshold' => $threshold,
            'academic_year' => $academicYear,
            'date' => now()->format('d/m/Y'),
        ];

        $pdf = Pdf::loadView('exports.teacher_recap_pdf', $data);
        
        $fileName = 'recapitulatif_' . strtolower(str_replace(' ', '_', $teacher->full_name)) . '.pdf';
        return $pdf->download($fileName);
    }
}

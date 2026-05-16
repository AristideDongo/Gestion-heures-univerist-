<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\AcademicYearRequest;
use App\Http\Requests\Settings\GeneralSettingRequest;
use App\Http\Requests\Settings\HourlyRateRequest;
use App\Models\AcademicYear;
use App\Models\AppSetting;
use App\Models\HourlyRateHistory;
use App\Services\Settings\AcademicYearService;
use App\Services\Settings\AppSettingService;
use App\Services\Settings\AdminUserService;
use App\Services\Settings\HourlyRateService;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Contrôleur SettingsController – Paramétrage global (Admin uniquement).
 *
 * Principe SRP : orchestre uniquement, délègue aux Services.
 * Toutes les routes sont protégées par 'role:admin' dans web.php.
 */
class SettingsController extends Controller
{
    public function __construct(
        private readonly AcademicYearService $academicYearService,
        private readonly HourlyRateService   $hourlyRateService,
        private readonly AppSettingService   $appSettingService,
        private readonly AdminUserService    $adminUserService,
    ) {}

    // ─────────────────────────────────────────────────────────────────────────
    // PAGE PRINCIPALE (onglets)
    // ─────────────────────────────────────────────────────────────────────────

    /**
     * Page principale avec onglets : Années / Taux horaires / Général.
     */
    public function index(): View
    {
        $academicYears  = $this->academicYearService->getAll();
        $activeYear     = AcademicYear::getActive();
        $hourlyRates    = $activeYear
            ? $this->hourlyRateService->getGroupedByGrade($activeYear->id)
            : [];
        $allSettings    = AppSetting::getAllCached();
        $grades         = AppSetting::getList('teacher_grades', AppSetting::DEFAULT_TEACHER_GRADES);
        $teacherStatuses = AppSetting::getList('teacher_statuses', AppSetting::DEFAULT_TEACHER_STATUSES);
        $teacherDepartments = AppSetting::getList('teacher_departments', AppSetting::DEFAULT_TEACHER_DEPARTMENTS);
        $allAcademicYears = $academicYears; 
        $adminUsers = $this->adminUserService->getAdministrators();

        return view('admin.settings.index', compact(
            'academicYears',
            'activeYear',
            'hourlyRates',
            'allSettings',
            'grades',
            'teacherStatuses',
            'teacherDepartments',
            'allAcademicYears',
            'adminUsers'
        ));
    }

    // ─────────────────────────────────────────────────────────────────────────
    // GESTION DES ACCÈS
    // ─────────────────────────────────────────────────────────────────────────

    public function storeUser(\Illuminate\Http\Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'role'       => 'required|in:admin,secretary,director,accountant',
        ]);

        $result = $this->adminUserService->createUser($validated);

        return redirect()->route('admin.settings.index', ['tab' => 'access'])
                         ->with('success', "Utilisateur {$result['user']->full_name} créé. Mot de passe provisoire : {$result['password']}");
    }

    public function updateUser(\Illuminate\Http\Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'role'       => 'required|in:admin,secretary,director,accountant',
        ]);

        $this->adminUserService->updateUser($user, $validated);

        return redirect()->route('admin.settings.index', ['tab' => 'access'])
                         ->with('success', "Utilisateur mis à jour.");
    }

    public function destroyUser(User $user): RedirectResponse
    {
        try {
            $this->adminUserService->deleteUser($user);
            return redirect()->route('admin.settings.index', ['tab' => 'access'])
                             ->with('success', "Accès supprimé.");
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.settings.index', ['tab' => 'access'])
                             ->with('error', $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    // ANNÉES ACADÉMIQUES
    // ─────────────────────────────────────────────────────────────────────────

    /** Crée une nouvelle année académique. */
    public function storeAcademicYear(AcademicYearRequest $request): RedirectResponse
    {
        $this->academicYearService->create($request->validated());

        return redirect()->route('admin.settings.index', ['tab' => 'years'])
                         ->with('success', 'Année académique créée avec succès.');
    }

    /** Active une année académique (désactive les autres). */
    public function activateAcademicYear(AcademicYear $academicYear): RedirectResponse
    {
        $this->academicYearService->activate($academicYear);

        return redirect()->route('admin.settings.index', ['tab' => 'years'])
                         ->with('success', "L'année \"{$academicYear->label}\" est maintenant active.");
    }

    /** Archive une année académique. */
    public function archiveAcademicYear(AcademicYear $academicYear): RedirectResponse
    {
        try {
            $this->academicYearService->archive($academicYear);
            return redirect()->route('admin.settings.index', ['tab' => 'years'])
                             ->with('success', "L'année \"{$academicYear->label}\" a été archivée.");
        } catch (\RuntimeException $e) {
            return redirect()->route('admin.settings.index', ['tab' => 'years'])
                             ->with('error', $e->getMessage());
        }
    }

    // ─────────────────────────────────────────────────────────────────────────
    // TAUX HORAIRES
    // ─────────────────────────────────────────────────────────────────────────

    /** Crée ou met à jour un taux horaire (upsert). */
    public function upsertHourlyRate(HourlyRateRequest $request): RedirectResponse
    {
        $this->hourlyRateService->upsert($request->validated());

        return redirect()->route('admin.settings.index', ['tab' => 'rates'])
                         ->with('success', 'Taux horaire mis à jour avec succès.');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // PARAMÈTRES GÉNÉRAUX
    // ─────────────────────────────────────────────────────────────────────────

    /** Met à jour les paramètres généraux. */
    public function updateGeneral(GeneralSettingRequest $request): RedirectResponse
    {
        $this->appSettingService->updateGeneral(
            $request->validated(),
            $request->file('university_logo')
        );

        return redirect()->route('admin.settings.index', ['tab' => 'general'])
                         ->with('success', 'Paramètres généraux mis à jour.');
    }
}

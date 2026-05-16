<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActivityRequest;
use App\Models\Activity;
use App\Models\Resource;
use App\Models\User;
use App\Services\ActivityService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function __construct(
        private readonly ActivityService $activityService
    ) {}

    public function index(Request $request): View
    {
        $user = auth()->user();
        $isAdminOrManagement = in_array($user->role, [
            User::ROLE_ADMIN, 
            User::ROLE_SECRETARY,
            User::ROLE_DIRECTOR,
            User::ROLE_ACCOUNTANT
        ]);

        $teacherId = $request->query('teacher_id') ? (int) $request->query('teacher_id') : null;
        
        // Si c'est un enseignant, il ne voit que ses propres activités
        if (!$isAdminOrManagement) {
            $teacherId = $user->id;
        }

        $status = $request->query('status');

        $activities = $this->activityService->getPaginatedActivities($teacherId, $status, 15);
        
        // Liste des enseignants pour le filtre (uniquement pour admin/management)
        $teachers = $isAdminOrManagement ? User::teachers()->get() : collect([$user]);
        
        $resources = Resource::with('sequence.course')->get();

        return view('shared.activities.index', compact('activities', 'teachers', 'resources', 'teacherId', 'status'));
    }

    public function store(ActivityRequest $request)
    {
        $this->activityService->createActivity($request->validated());
        return back()->with('success', 'Activité attribuée (en brouillon).');
    }

    public function validateActivity(Activity $activity)
    {
        $this->activityService->validateActivity($activity);
        return back()->with('success', 'Activité validée avec succès.');
    }

    public function destroy(Activity $activity)
    {
        try {
            $this->activityService->deleteActivity($activity);
            return back()->with('success', 'Activité supprimée.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}

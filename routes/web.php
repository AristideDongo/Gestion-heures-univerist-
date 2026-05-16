<?php

use App\Http\Controllers\Auth\ForcePasswordChangeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Web – Gestion des heures
|--------------------------------------------------------------------------
|
| Organisation :
|   1. Page d'accueil (redirect vers login)
|   2. Changement de mot de passe obligatoire
|   3. Routes Admin (middleware: auth + role:admin + force.password)
|   4. Routes Secrétaire (middleware: auth + role:secretary + force.password)
|   5. Routes Enseignant (middleware: auth + role:teacher + force.password)
|   6. Routes Auth générées par Breeze (login, logout, forgot-password, etc.)
|
*/

// ─────────────────────────────────────────────────────────────────────────────
// 1. Accueil → redirection vers login
// ─────────────────────────────────────────────────────────────────────────────
Route::get('/', function () {
     return redirect()->route('login');
});

// ─────────────────────────────────────────────────────────────────────────────
// 2. Changement de mot de passe obligatoire (accessible dès la connexion)
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
     Route::get('/password/change', [ForcePasswordChangeController::class, 'show'])
          ->name('password.change');

     Route::put('/password/change', [ForcePasswordChangeController::class, 'update'])
          ->name('password.change.update');

     // Profil (Breeze)
     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─────────────────────────────────────────────────────────────────────────────
// 3. Espace Administrateur
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin', 'force.password'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {
          Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

          // ── Feature 07 : Paramétrage ──────────────────────────────────────────
          Route::get('/settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])
               ->name('settings.index');

          // Années académiques
          Route::post('/settings/academic-years', [\App\Http\Controllers\Admin\SettingsController::class, 'storeAcademicYear'])
               ->name('settings.academic-years.store');
          Route::put('/settings/academic-years/{academicYear}/activate', [\App\Http\Controllers\Admin\SettingsController::class, 'activateAcademicYear'])
               ->name('settings.academic-years.activate');
          Route::put('/settings/academic-years/{academicYear}/archive', [\App\Http\Controllers\Admin\SettingsController::class, 'archiveAcademicYear'])
               ->name('settings.academic-years.archive');

          // Taux horaires
          Route::post('/settings/hourly-rates', [\App\Http\Controllers\Admin\SettingsController::class, 'upsertHourlyRate'])
               ->name('settings.hourly-rates.upsert');

          // Paramètres généraux
          Route::put('/settings/general', [\App\Http\Controllers\Admin\SettingsController::class, 'updateGeneral'])
               ->name('settings.general.update');

          // Gestion des accès (Admins & Secrétaires)
          Route::post('/settings/users', [\App\Http\Controllers\Admin\SettingsController::class, 'storeUser'])
               ->name('settings.users.store');
          Route::put('/settings/users/{user}', [\App\Http\Controllers\Admin\SettingsController::class, 'updateUser'])
               ->name('settings.users.update');
          Route::delete('/settings/users/{user}', [\App\Http\Controllers\Admin\SettingsController::class, 'destroyUser'])
               ->name('settings.users.destroy');

          // ── Feature 01 : Gestion des enseignants ─────────────────────────────
          Route::resource('teachers', \App\Http\Controllers\Shared\TeacherController::class)
               ->except(['create', 'show', 'edit']);

          // ── Feature 02 & 03 : Gestion des cours (et Séquences/Ressources via show)
          Route::resource('courses', \App\Http\Controllers\Shared\CourseController::class)
               ->except(['create', 'edit']);

          Route::resource('sequences', \App\Http\Controllers\Shared\SequenceController::class)
               ->only(['store', 'update', 'destroy']);

          Route::resource('resources', \App\Http\Controllers\Shared\ResourceController::class)
               ->only(['store', 'update', 'destroy']);

          // ── Feature 04 : Activités Pédagogiques ──────────────────────────────
          Route::resource('activities', \App\Http\Controllers\Shared\ActivityController::class)
               ->only(['index', 'store', 'destroy']);
          Route::put('activities/{activity}/validate', [\App\Http\Controllers\Shared\ActivityController::class, 'validateActivity'])
               ->name('activities.validate');

          // ── Exports ──────────────────────────────────────────────────────────
          Route::get('teachers/{teacher}/export-pdf', [\App\Http\Controllers\Shared\ExportController::class, 'exportTeacherPdf'])
               ->name('teachers.export-pdf');
          Route::get('teachers/{teacher}/export-excel', [\App\Http\Controllers\Shared\ExportController::class, 'exportTeacherExcel'])
               ->name('teachers.export-excel');
          Route::get('export-global', [\App\Http\Controllers\Shared\ExportController::class, 'exportGlobal'])
               ->name('export-global');
     });

// ─────────────────────────────────────────────────────────────────────────────
// 4. Espace Secrétaire principal
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:secretary,director,accountant', 'force.password'])
     ->prefix('secretary')
     ->name('secretary.')
     ->group(function () {
          Route::get('/dashboard', [DashboardController::class, 'secretary'])->name('dashboard');

          // ── Feature 01 : Gestion des enseignants ─────────────────────────────
          Route::resource('teachers', \App\Http\Controllers\Shared\TeacherController::class)
               ->except(['create', 'show', 'edit'])
               ->parameters(['teachers' => 'teacher']);

          // ── Feature 02 & 03 : Gestion des cours (et Séquences/Ressources via show)
          Route::resource('courses', \App\Http\Controllers\Shared\CourseController::class)
               ->except(['create', 'edit'])
               ->parameters(['courses' => 'course']);

          Route::resource('sequences', \App\Http\Controllers\Shared\SequenceController::class)
               ->only(['store', 'update', 'destroy']);

          Route::resource('resources', \App\Http\Controllers\Shared\ResourceController::class)
               ->only(['store', 'update', 'destroy']);

          // ── Feature 04 : Activités Pédagogiques ──────────────────────────────
          Route::resource('activities', \App\Http\Controllers\Shared\ActivityController::class)
               ->only(['index', 'store', 'destroy'])
               ->parameters(['activities' => 'activity']);
          Route::put('activities/{activity}/validate', [\App\Http\Controllers\Shared\ActivityController::class, 'validateActivity'])
               ->name('activities.validate');

          // ── Exports ──────────────────────────────────────────────────────────
          Route::get('teachers/{teacher}/export-pdf', [\App\Http\Controllers\Shared\ExportController::class, 'exportTeacherPdf'])
               ->name('teachers.export-pdf');
          Route::get('teachers/{teacher}/export-excel', [\App\Http\Controllers\Shared\ExportController::class, 'exportTeacherExcel'])
               ->name('teachers.export-excel');
          Route::get('export-global', [\App\Http\Controllers\Shared\ExportController::class, 'exportGlobal'])
               ->name('export-global');
     });

// ─────────────────────────────────────────────────────────────────────────────
// 5. Espace Enseignant
// ─────────────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:teacher', 'force.password'])
     ->prefix('teacher')
     ->name('teacher.')
     ->group(function () {
          Route::get('/dashboard', [DashboardController::class, 'teacher'])->name('dashboard');
          Route::get('/my-recap/download', [\App\Http\Controllers\Shared\ExportController::class, 'downloadMyRecap'])
               ->name('recap.download');

          // Activities (view and create as drafts)
          Route::get('/activities', [\App\Http\Controllers\Shared\ActivityController::class, 'index'])
               ->name('activities.index');
          Route::post('/activities', [\App\Http\Controllers\Shared\ActivityController::class, 'store'])
               ->name('activities.store');
     });

// ─────────────────────────────────────────────────────────────────────────────
// 6. Routes d'authentification Breeze (login, logout, forgot/reset password)
// ─────────────────────────────────────────────────────────────────────────────
require __DIR__ . '/auth.php';

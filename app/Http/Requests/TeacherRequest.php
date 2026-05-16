<?php

namespace App\Http\Requests;

use App\Models\AppSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest TeacherRequest - Validation des données d'un enseignant.
 */
class TeacherRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isSecretary());
    }

    public function rules(): array
    {
        $teacherId = $this->route('teacher') ? $this->route('teacher')->id : null;
        $grades = AppSetting::getList('teacher_grades', AppSetting::DEFAULT_TEACHER_GRADES);
        $statuses = AppSetting::getList('teacher_statuses', AppSetting::DEFAULT_TEACHER_STATUSES);
        $departments = AppSetting::getList('teacher_departments', AppSetting::DEFAULT_TEACHER_DEPARTMENTS);

        return [
            'first_name'  => 'required|string|min:2|max:100',
            'last_name'   => 'required|string|min:2|max:100',
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($teacherId)],
            'phone'       => 'nullable|string|max:20',
            'grade'       => ['required', Rule::in($grades)],
            'status'      => ['required', Rule::in($statuses)],
            'department'  => ['required', Rule::in($departments)],
            'hourly_rate' => 'required|numeric|min:0',
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name'  => 'prénom',
            'last_name'   => 'nom',
            'email'       => 'adresse email',
            'phone'       => 'téléphone',
            'grade'       => 'grade',
            'status'      => 'statut',
            'department'  => 'département',
            'hourly_rate' => 'taux horaire',
        ];
    }
}

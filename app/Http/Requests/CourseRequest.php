<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * FormRequest CourseRequest – Validation des données d'un cours.
 */
class CourseRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Seuls les admins et secrétaires peuvent gérer les cours
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isSecretary());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // En cas de mise à jour, on ignore l'ID du cours courant pour la règle 'unique'
        $courseId = $this->route('course') ? $this->route('course')->id : null;

        return [
            'title'       => ['required', 'string', 'max:255', Rule::unique('courses', 'title')->ignore($courseId)],
            'program'     => 'required|string|max:100',
            'level'       => ['required', Rule::in(['L1', 'L2', 'L3', 'M1', 'M2'])],
            'semester'    => ['required', Rule::in([1, 2])],
            'total_hours' => 'required|integer|min:1|max:1000',
            'credits'     => 'required|integer|min:1|max:30',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'title'       => 'intitulé',
            'program'     => 'filière',
            'level'       => 'niveau',
            'semester'    => 'semestre',
            'total_hours' => 'nombre d\'heures',
            'credits'     => 'crédits',
        ];
    }
}

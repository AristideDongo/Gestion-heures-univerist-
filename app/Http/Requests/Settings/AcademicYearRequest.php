<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest AcademicYearRequest – Validation des années académiques.
 */
class AcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        // Pour l'update, on ignore l'enregistrement courant dans le unique
        $yearId = $this->route('academicYear')?->id;

        return [
            'label'      => "required|string|max:20|unique:academic_years,label,{$yearId}",
            'start_date' => 'required|date',
            'end_date'   => 'required|date|after:start_date',
        ];
    }

    public function messages(): array
    {
        return [
            'label.required'      => 'Le libellé de l\'année est obligatoire.',
            'label.unique'        => 'Cette année académique existe déjà.',
            'start_date.required' => 'La date de début est obligatoire.',
            'end_date.required'   => 'La date de fin est obligatoire.',
            'end_date.after'      => 'La date de fin doit être après la date de début.',
        ];
    }
}

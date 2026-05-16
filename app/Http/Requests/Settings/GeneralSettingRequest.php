<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest GeneralSettingRequest - Validation des paramètres généraux.
 */
class GeneralSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'university_name'               => 'required|string|max:200',
            'university_email'              => 'required|email|max:150',
            'complementary_hours_threshold' => 'required|integer|min:1|max:9999',
            'university_logo'               => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'teacher_grades'                => 'required|string|max:2000',
            'teacher_statuses'              => 'required|string|max:2000',
            'teacher_departments'           => 'required|string|max:2000',
        ];
    }

    public function messages(): array
    {
        return [
            'university_name.required'               => 'Le nom de l\'université est obligatoire.',
            'university_email.required'              => 'L\'email de contact est obligatoire.',
            'university_email.email'                 => 'L\'email n\'est pas valide.',
            'complementary_hours_threshold.required' => 'Le seuil d\'heures complémentaires est obligatoire.',
            'complementary_hours_threshold.min'      => 'Le seuil doit être au moins 1 heure.',
            'teacher_grades.required'                => 'La liste des grades est obligatoire.',
            'teacher_statuses.required'              => 'La liste des statuts est obligatoire.',
            'teacher_departments.required'           => 'La liste des départements est obligatoire.',
            'university_logo.image'                  => 'Le fichier doit être une image.',
            'university_logo.mimes'                  => 'Le logo doit être en JPEG, PNG ou SVG.',
            'university_logo.max'                    => 'Le logo ne doit pas dépasser 2 Mo.',
        ];
    }
}

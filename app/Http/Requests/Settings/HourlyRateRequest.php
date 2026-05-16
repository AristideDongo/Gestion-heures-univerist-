<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

/**
 * FormRequest HourlyRateRequest – Validation des taux horaires.
 */
class HourlyRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => 'required|exists:academic_years,id',
            'grade'            => 'required|string|max:100',
            'rate'             => 'required|numeric|min:0|max:9999999',
        ];
    }

    public function messages(): array
    {
        return [
            'academic_year_id.required' => 'L\'année académique est obligatoire.',
            'academic_year_id.exists'   => 'L\'année académique sélectionnée n\'existe pas.',
            'grade.required'            => 'Le grade est obligatoire.',
            'grade.string'              => 'Le grade sélectionné est invalide.',
            'rate.required'             => 'Le taux horaire est obligatoire.',
            'rate.numeric'              => 'Le taux doit être un nombre.',
            'rate.min'                  => 'Le taux ne peut pas être négatif.',
        ];
    }
}

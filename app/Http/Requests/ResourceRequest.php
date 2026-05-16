<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isSecretary());
    }

    public function rules(): array
    {
        return [
            'sequence_id'      => 'required|exists:sequences,id',
            'type'             => ['required', Rule::in(['contenu', 'video', 'quiz', 'interactif', 'evaluation'])],
            'complexity_level' => ['required', 'integer', Rule::in([1, 2, 3])],
            'is_update'        => 'boolean',
        ];
    }
}

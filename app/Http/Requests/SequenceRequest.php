<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SequenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isSecretary());
    }

    public function rules(): array
    {
        return [
            'course_id' => 'required|exists:courses,id',
            'title'     => 'required|string|max:255',
            'order'     => 'nullable|integer|min:0',
        ];
    }
}

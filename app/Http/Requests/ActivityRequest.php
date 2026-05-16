<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ActivityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isAdmin() || auth()->user()->isSecretary());
    }

    public function rules(): array
    {
        return [
            'teacher_id'  => 'required|exists:users,id',
            'resource_id' => 'required|exists:resources,id',
        ];
    }
}

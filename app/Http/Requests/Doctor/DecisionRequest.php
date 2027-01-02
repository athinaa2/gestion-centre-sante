<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class DecisionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'doctor';
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:approve,refuse,postpone'],
            // RG6 : justification obligatoire pour refuser ou reporter.
            'justification' => ['nullable', 'required_unless:decision,approve', 'string', 'max:255'],
            'starts_at' => ['nullable', 'required_if:decision,postpone', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return ['justification.required_unless' => 'La justification est obligatoire.'];
    }
}

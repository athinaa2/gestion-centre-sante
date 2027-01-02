<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
    }

    public function rules(): array
    {
        $rules = [
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:191', Rule::unique('users', 'email')->ignore($this->route('user'))],
        ];

        // Rôle choisi à la création seulement. Les patients passent par les demandes de compte.
        if ($this->isMethod('post')) {
            $rules['role'] = ['required', Rule::in(['doctor', 'nurse', 'admin'])];
        }

        return $rules;
    }
}

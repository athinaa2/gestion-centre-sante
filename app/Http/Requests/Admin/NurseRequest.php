<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NurseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $rules = ['service_id' => ['required', 'integer', 'exists:services,id']];

        // Le compte n'est choisi qu'à la création : il ne change plus ensuite.
        if ($this->isMethod('post')) {
            $rules['user_id'] = ['required', 'integer',
                Rule::exists('users', 'id')->where('role', 'nurse'),
                Rule::unique('nurses', 'user_id')];
        }

        return $rules;
    }
}

<?php

namespace App\Http\Requests\Patient;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'patient';
    }

    public function rules(): array
    {
        return [
            'exam_type_id' => ['required', 'integer', 'exists:exam_types,id'],
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'starts_at' => ['required', 'date_format:Y-m-d H:i', 'after:now'],
            'reason' => ['nullable', 'string', 'max:255'],
        ];
    }
}

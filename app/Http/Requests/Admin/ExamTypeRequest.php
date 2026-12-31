<?php

namespace App\Http\Requests\Admin;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExamTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120',
                Rule::unique('exam_types')->ignore($this->route('exam_type'))],
            'duration_minutes' => ['required', 'integer', 'between:5,480'],
            'preparation' => ['nullable', 'string', 'max:2000'],
            'specialty_id' => ['required', 'integer', 'exists:specialties,id'],
            'device_type' => ['required', Rule::in(array_keys(Room::DEVICE_TYPES))],
            'is_active' => ['required', 'boolean'],
        ];
    }
}

<?php

namespace App\Http\Requests\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class ScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'doctor';
    }

    public function rules(): array
    {
        return [
            'days' => ['required', 'array:1,2,3,4,5,6,7'],
            'days.*.open' => ['nullable', 'boolean'],
            'days.*.start' => ['nullable', 'required_if:days.*.open,1', 'date_format:H:i'],
            'days.*.end' => ['nullable', 'required_if:days.*.open,1', 'date_format:H:i', 'after:days.*.start'],
        ];
    }
}

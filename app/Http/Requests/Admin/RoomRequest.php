<?php

namespace App\Http\Requests\Admin;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120',
                Rule::unique('rooms')->ignore($this->route('room'))],
            'device_type' => ['required', Rule::in(array_keys(Room::DEVICE_TYPES))],
            'service_id' => ['required', 'integer', 'exists:services,id'],
            'status' => ['required', Rule::in(array_keys(Room::STATUSES))],
        ];
    }
}

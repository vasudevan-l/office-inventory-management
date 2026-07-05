<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCabinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'floor_id' => 'required|exists:floors,id',
            'cabin_number' => 'required|string|max:50',
            'capacity_seats' => 'required|integer|min:1',
            'is_furnished' => 'boolean',
            'has_meeting_room' => 'boolean',
            'has_parking' => 'boolean',
            'monthly_rent' => 'required|numeric|min:0',
            'status' => 'in:Available,Reserved,Occupied,Maintenance'
        ];
    }
}

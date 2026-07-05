<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequirementRequest extends FormRequest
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
            'client_name' => 'required|string|max:255',
            'client_email' => 'required|email|max:255',
            'seats_needed' => 'required|integer|min:1',
            'budget' => 'required|numeric|min:0',
            'preferred_building_id' => 'nullable|exists:buildings,id',
            'preferred_city' => 'nullable|string|max:255',
            'needs_meeting_room' => 'boolean',
            'needs_parking' => 'boolean',
            'needs_furnished' => 'boolean'
        ];
    }
}

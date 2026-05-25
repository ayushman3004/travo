<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation rules for creating a new trip itinerary.
 */
class StoreTripRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Auth middleware handles access control
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'destination_id' => ['required', 'integer', 'exists:destinations,id'],
            'days'           => ['required', 'integer', 'min:1', 'max:30'],
            'budget'         => ['required', 'numeric', 'min:0', 'max:100000'],
            'interests'      => ['nullable', 'array'],
            'interests.*'    => ['string', 'in:culture,food,adventure,relaxation,nightlife,shopping,nature,photography,history,sports'],
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'destination_id.required' => 'Please select a destination for your trip.',
            'days.required'           => 'Please enter the number of days.',
            'days.min'                => 'A trip must be at least 1 day.',
            'days.max'                => 'A trip cannot exceed 30 days.',
            'budget.required'         => 'Please enter your budget.',
            'budget.min'              => 'Budget must be a positive number.',
        ];
    }
}

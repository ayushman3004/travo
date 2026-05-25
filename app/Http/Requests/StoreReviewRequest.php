<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validation rules for submitting a destination review.
 */
class StoreReviewRequest extends FormRequest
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
            'rating'         => ['required', 'integer', 'min:1', 'max:5'],
            'comment'        => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * Custom error messages.
     */
    public function messages(): array
    {
        return [
            'rating.required'  => 'Please select a rating.',
            'rating.min'       => 'Rating must be at least 1 star.',
            'rating.max'       => 'Rating cannot exceed 5 stars.',
            'comment.required' => 'Please write a review comment.',
            'comment.min'      => 'Your review must be at least 10 characters.',
            'comment.max'      => 'Your review cannot exceed 1000 characters.',
        ];
    }
}

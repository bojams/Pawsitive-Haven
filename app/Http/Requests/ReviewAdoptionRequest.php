<?php

namespace App\Http\Requests;

use App\Enums\AdoptionStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReviewAdoptionRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([AdoptionStatus::Approved->value, AdoptionStatus::Rejected->value])],
            'review_notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

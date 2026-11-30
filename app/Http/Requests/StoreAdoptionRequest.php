<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAdoptionRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'animal_id' => ['required', 'uuid', 'exists:animals,id'],
            'reason' => ['required', 'string', 'max:2000'],
            'living_condition' => ['required', 'string', 'max:2000'],
            'experience' => ['nullable', 'string', 'max:2000'],
            'contact_phone' => ['required', 'string', 'max:20', 'regex:/^(\+?62|0)8[0-9]{8,12}$/'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->contact_phone)) {
            $this->merge([
                'contact_phone' => preg_replace('/[\s\-().]/', '', $this->contact_phone),
            ]);
        }
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'reason' => 'reason for adoption',
            'living_condition' => 'living conditions',
            'experience' => 'pet care experience',
            'contact_phone' => 'phone number',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'contact_phone.regex' => 'Please enter a valid phone number.',
        ];
    }
}

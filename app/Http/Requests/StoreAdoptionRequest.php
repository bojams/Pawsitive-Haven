<?php

namespace App\Http\Requests;

use App\Support\PhoneNumber;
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
            'contact_phone' => ['required', 'string', 'regex:/^[0-9]{1,13}$/'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->contact_phone)) {
            $this->merge([
                'contact_phone' => PhoneNumber::normalize($this->contact_phone),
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
            'contact_phone.regex' => 'Please enter up to 13 digits.',
        ];
    }
}

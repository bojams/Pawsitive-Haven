<?php

namespace App\Http\Requests\Settings;

use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class AccountUpdateRequest extends FormRequest
{
    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'regex:/^[0-9]{1,13}$/'],
            'address' => ['nullable', 'string', 'max:1000'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->phone)) {
            $this->merge(['phone' => PhoneNumber::normalize($this->phone)]);
        }
    }
}

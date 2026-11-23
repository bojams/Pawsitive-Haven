<?php

namespace App\Http\Requests\Admin;

use App\Enums\AnimalGender;
use App\Enums\AnimalSize;
use App\Enums\AnimalStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnimalRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', Rule::enum(AnimalGender::class)],
            'age_months' => ['nullable', 'integer', 'min:0', 'max:600'],
            'size' => ['nullable', Rule::enum(AnimalSize::class)],
            'description' => ['nullable', 'string', 'max:5000'],
            'health_status' => ['nullable', 'string', 'max:100'],
            'vaccinated' => ['boolean'],
            'sterilized' => ['boolean'],
            'status' => ['required', Rule::enum(AnimalStatus::class)],
            'shelter_location' => ['nullable', 'string', 'max:150'],

            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => ['image', 'max:2048'],
            'removed_photo_ids' => ['nullable', 'array'],
            'removed_photo_ids.*' => ['integer'],

            'medical_notes' => ['nullable', 'array'],
            'medical_notes.*.id' => ['nullable', 'integer'],
            'medical_notes.*.note_date' => ['required', 'date'],
            'medical_notes.*.note' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama hewan',
            'species' => 'spesies',
            'breed' => 'ras',
            'gender' => 'jenis kelamin',
            'age_months' => 'umur (bulan)',
            'size' => 'ukuran',
            'health_status' => 'status kesehatan',
            'shelter_location' => 'lokasi shelter',
            'photos.*' => 'foto',
        ];
    }
}

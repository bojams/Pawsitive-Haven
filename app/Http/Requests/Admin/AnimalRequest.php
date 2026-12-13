<?php

namespace App\Http\Requests\Admin;

use App\Enums\AnimalGender;
use App\Enums\AnimalSize;
use App\Enums\AnimalStatus;
use App\Models\Animal;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AnimalRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'registry_code' => ['nullable', 'string', 'max:20'],
            'species' => ['required', 'string', 'max:50'],
            'breed' => ['nullable', 'string', 'max:100'],
            'gender' => ['required', Rule::enum(AnimalGender::class)],
            'age_months' => ['nullable', 'integer', 'min:0', 'max:600'],
            'size' => ['nullable', Rule::enum(AnimalSize::class)],
            'weight_kg' => ['nullable', 'numeric', 'min:0', 'max:200'],
            'description' => ['nullable', 'string', 'max:5000'],
            'health_status' => ['nullable', 'string', 'max:100'],
            'vaccinated' => ['boolean'],
            'sterilized' => ['boolean'],
            'microchipped' => ['boolean'],
            'status' => ['required', Rule::enum(AnimalStatus::class)],
            'shelter_location' => ['nullable', 'string', 'max:150'],

            'photos' => ['nullable', 'array', 'max:6'],
            'photos.*' => ['image', 'mimes:jpeg,jpg,png,gif,webp', 'max:2048'],
            'removed_photo_ids' => ['nullable', 'array'],
            'removed_photo_ids.*' => ['uuid'],

            'medical_notes' => ['nullable', 'array'],
            'medical_notes.*.id' => ['nullable', 'uuid'],
            'medical_notes.*.note_date' => ['required', 'date'],
            'medical_notes.*.note' => ['required', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $animal = $this->route('animal');

                if (! $animal instanceof Animal) {
                    return;
                }

                $removedIds = array_values(array_filter(
                    (array) $this->input('removed_photo_ids', []),
                    fn (mixed $id): bool => is_string($id),
                ));

                $remainingCount = $animal->photos()
                    ->when($removedIds !== [], fn ($query) => $query->whereNotIn('id', $removedIds))
                    ->count();

                $newCount = count($this->file('photos', []));

                if (($remainingCount + $newCount) > 6) {
                    $validator->errors()->add('photos', 'An animal may have at most 6 photos in total.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'animal name',
            'registry_code' => 'registry code',
            'species' => 'species',
            'breed' => 'breed',
            'gender' => 'gender',
            'age_months' => 'age (months)',
            'size' => 'size',
            'weight_kg' => 'weight (kg)',
            'health_status' => 'health status',
            'shelter_location' => 'shelter location',
            'photos.*' => 'photo',
        ];
    }
}

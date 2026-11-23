<?php

namespace Database\Factories;

use App\Models\Animal;
use App\Models\AnimalMedicalNote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnimalMedicalNote>
 */
class AnimalMedicalNoteFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'animal_id' => Animal::factory(),
            'note_date' => fake()->dateTimeBetween('-6 months')->format('Y-m-d'),
            'note' => fake()->sentence(8),
        ];
    }
}

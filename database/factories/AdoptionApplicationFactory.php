<?php

namespace Database\Factories;

use App\Enums\AdoptionStatus;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AdoptionApplication>
 */
class AdoptionApplicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'animal_id' => Animal::factory(),
            'applicant_id' => User::factory(),
            'reason' => fake()->paragraph(),
            'living_condition' => 'House with fenced yard • Quiet residential street',
            'experience' => fake()->sentence(),
            'contact_phone' => fake()->numerify('08##########'),
            'status' => AdoptionStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => AdoptionStatus::Approved,
            'reviewed_by' => User::factory(),
            'review_notes' => 'Application approved after home check.',
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => AdoptionStatus::Rejected,
            'reviewed_by' => User::factory(),
            'review_notes' => 'Living arrangement does not meet companion needs.',
        ]);
    }
}

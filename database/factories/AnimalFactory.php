<?php

namespace Database\Factories;

use App\Enums\AnimalGender;
use App\Enums\AnimalSize;
use App\Enums\AnimalStatus;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Animal>
 */
class AnimalFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $species = fake()->randomElement(['Cat', 'Dog']);

        return [
            'name' => fake()->firstName(),
            'species' => $species,
            'breed' => fake()->randomElement(['Domestic Shorthair', 'Persian', 'Golden Retriever', 'Beagle Mix']),
            'gender' => fake()->randomElement(AnimalGender::cases()),
            'age_months' => fake()->numberBetween(2, 96),
            'size' => fake()->randomElement(AnimalSize::cases()),
            'description' => fake()->paragraph(),
            'health_status' => fake()->randomElement(['Healthy', 'Under care', 'Recovering']),
            'vaccinated' => fake()->boolean(70),
            'sterilized' => fake()->boolean(50),
            'status' => AnimalStatus::Available,
            'shelter_location' => 'Pawsitive Haven South Jakarta Sanctuary',
            'created_by' => User::factory(),
        ];
    }

    public function adopted(): static
    {
        return $this->state(fn () => ['status' => AnimalStatus::Adopted]);
    }
}

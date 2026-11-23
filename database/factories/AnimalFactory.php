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
        $species = fake()->randomElement(['Kucing', 'Anjing', 'Kelinci']);

        return [
            'name' => fake()->firstName(),
            'species' => $species,
            'breed' => fake()->randomElement(['Domestik', 'Persia', 'Anggora', 'Golden Retriever', 'Poodle']),
            'gender' => fake()->randomElement(AnimalGender::cases()),
            'age_months' => fake()->numberBetween(2, 96),
            'size' => fake()->randomElement(AnimalSize::cases()),
            'description' => fake()->paragraph(),
            'health_status' => fake()->randomElement(['Sehat', 'Dalam perawatan', 'Pemulihan']),
            'vaccinated' => fake()->boolean(70),
            'sterilized' => fake()->boolean(50),
            'status' => AnimalStatus::Available,
            'shelter_location' => 'Shelter Denpasar',
            'created_by' => User::factory(),
        ];
    }

    public function adopted(): static
    {
        return $this->state(fn () => ['status' => AnimalStatus::Adopted]);
    }
}

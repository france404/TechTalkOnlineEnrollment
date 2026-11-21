<?php

namespace Database\Factories;

use App\Models\ApplicantProfile;
use App\Models\TrainingLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TrainingLocation>
 */
class TrainingLocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company().' Training Center',
            'region' => fake()->randomElement(array_keys(ApplicantProfile::REGIONS)),
            'address' => fake()->optional()->streetAddress(),
            'is_active' => true,
        ];
    }

    /**
     * Inactive training location.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}

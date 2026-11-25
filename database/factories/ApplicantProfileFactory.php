<?php

namespace Database\Factories;

use App\Models\ApplicantProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ApplicantProfile>
 */
class ApplicantProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'date_of_birth' => now()->subYears(25)->toDateString(),
            'gender' => fake()->randomElement(['male', 'female', 'other', 'prefer_not_to_say']),
            'civil_status' => fake()->randomElement(['single', 'married', 'annulled', 'separated', 'widowed']),
            'complete_address' => fake()->streetAddress().', Quezon City',
            'region' => fake()->randomElement(array_keys(ApplicantProfile::REGIONS)),
            'emergency_contact_person' => fake()->name(),
            'emergency_contact_number' => '09'.fake()->numerify('#########'),
            'occupation' => fake()->optional()->jobTitle(),
            'previous_repair_experience' => 'none',
            'technician_knowledge' => fake()->randomElement(array_keys(ApplicantProfile::TECHNICIAN_KNOWLEDGE_LEVELS)),
        ];
    }
}

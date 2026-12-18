<?php

namespace Database\Factories;

use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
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
            'enrollment_id' => null,
            'rating' => fake()->numberBetween(Testimonial::MIN_RATING, Testimonial::MAX_RATING),
            'role_title' => fake()->jobTitle(),
            'quote' => fake()->sentence(14),
            'is_published' => true,
            'published_at' => now(),
        ];
    }

    /**
     * Testimonial hidden from the public homepage.
     */
    public function hidden(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}

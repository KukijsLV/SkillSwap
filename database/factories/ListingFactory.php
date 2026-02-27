<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Listing>
 */
class ListingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $categories = ['programming', 'design', 'writing', 'music', 'cooking', 'languages', 'fitness', 'tutoring', 'handyman', 'other'];
        $skills = ['PHP', 'Python', 'JavaScript', 'Web Design', 'Graphic Design', 'Logo Design', 'Technical Writing', 'Copywriting', 'Guitar', 'Piano', 'Vocal Training', 'Cooking', 'Baking', 'Spanish', 'French', 'German', 'Fitness Training', 'Yoga', 'Tutoring', 'Plumbing'];

        return [
            'category' => fake()->randomElement($categories),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraphs(2, true),
            'offered_skill' => fake()->randomElement($skills),
            'wanted_skill' => fake()->randomElement($skills),
            'status' => fake()->randomElement(['active', 'completed', 'inactive']),
        ];
    }
}

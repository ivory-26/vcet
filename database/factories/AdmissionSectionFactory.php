<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdmissionSection>
 */
class AdmissionSectionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'slug' => fake()->unique()->slug(2),
            'navigation_title' => fake()->sentence(3),
            'title' => fake()->sentence(3),
            'summary' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'section_type' => fake()->randomElement(['course_list', 'document_list', 'mixed']),
            'has_dropdown' => false,
            'dropdown_key' => null,
            'content' => null,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 20),
        ];
    }
}

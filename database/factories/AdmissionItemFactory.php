<?php

namespace Database\Factories;

use App\Models\AdmissionSection;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdmissionItem>
 */
class AdmissionItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'admission_section_id' => AdmissionSection::factory(),
            'item_type' => fake()->randomElement(['course', 'document']),
            'title' => fake()->sentence(4),
            'subtitle' => fake()->optional()->sentence(3),
            'description' => fake()->optional()->paragraph(),
            'category' => fake()->optional()->word(),
            'academic_year' => fake()->optional()->numerify('20##-##'),
            'badge' => fake()->optional()->word(),
            'tag' => fake()->optional()->words(2, true),
            'group_key' => fake()->optional()->slug(),
            'group_label' => fake()->optional()->words(2, true),
            'intake' => fake()->optional()->numberBetween(24, 180),
            'metadata' => null,
            'external_url' => fake()->optional()->url(),
            'image_name' => null,
            'image_mime_type' => null,
            'image_size' => null,
            'image_content' => null,
            'pdf_name' => null,
            'pdf_mime_type' => null,
            'pdf_size' => null,
            'pdf_content' => null,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 50),
        ];
    }
}

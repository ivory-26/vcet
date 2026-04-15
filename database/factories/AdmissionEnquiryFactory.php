<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdmissionEnquiry>
 */
class AdmissionEnquiryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '+91'.fake()->numerify('##########'),
            'state' => fake()->state(),
            'city' => fake()->city(),
            'department' => fake()->randomElement([
                'Computer Engineering',
                'Information Technology',
                'Electronics & Telecom',
                'Mechanical Engineering',
                'Civil Engineering',
                'AI & Data Science',
                'Computer Science & DS',
            ]),
            'course' => fake()->randomElement(['B.E.', 'M.E.', 'MBA', 'MCA']),
            'specialization' => fake()->randomElement([
                'General', 'Cyber Security', 'Data Science', 'VLSI', 'Structural',
            ]),
            'message' => null,
            'source' => 'general',
            'consent' => true,
            'ip_address' => fake()->ipv4(),
            'is_read' => false,
        ];
    }
}

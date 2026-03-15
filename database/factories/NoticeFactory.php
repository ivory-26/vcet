<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notice>
 */
class NoticeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'body' => fake()->paragraph(3),
            'type' => fake()->randomElement(['general', 'info', 'warning', 'urgent']),
            'link_url' => fake()->optional(0.4)->url(),
            'link_label' => fake()->optional(0.4)->words(3, true),
            'is_active' => true,
            'deactivates_at' => null,
            'added_by' => User::factory(),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    public function withDeactivation(): static
    {
        return $this->state(fn (array $attributes) => [
            'deactivates_at' => now()->addDays(7),
        ]);
    }
}

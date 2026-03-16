<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PlacementYearStat>
 */
class PlacementYearStatFactory extends Factory
{
    public function definition(): array
    {
        return [
            'year'       => fake()->unique()->numerify('20##-##'),
            'count'      => fake()->numberBetween(100, 400),
            'is_covid'   => false,
            'is_ongoing' => false,
            'sort_order' => fake()->unique()->numberBetween(1, 999),
        ];
    }

    public function covid(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_covid' => true,
        ]);
    }

    public function ongoing(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_ongoing' => true,
        ]);
    }
}

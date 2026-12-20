<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class EducationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'institution' => fake()->company() . ' University',
            'degree' => 'Software Engineering',
            'period' => '2025 - Sekarang',
            'description' => fake()->sentence(),
            'sort_order' => 1,
        ];
    }
}

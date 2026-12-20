<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->words(2, true)),
            'category' => fake()->randomElement(['Frontend', 'Backend', 'Design', 'Other']),
            'level' => fake()->randomElement(['Beginner', 'Intermediate', 'Advanced']),
        ];
    }
}

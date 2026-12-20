<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'display_name' => 'NouV',
            'nim' => '25/567748/SV/27252',
            'headline' => 'Web Developer & UI Enthusiast',
            'bio' => fake()->paragraph(),
            'email' => fake()->safeEmail(),
            'github_url' => 'https://github.com/Nouv-UI',
            'linkedin_url' => 'https://www.linkedin.com/in/naufalfitriarto/',
        ];
    }
}

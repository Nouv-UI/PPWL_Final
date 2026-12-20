<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'category_id' => Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraphs(2, true),
            'role' => 'Web Developer',
            'status' => 'published',
            'project_date' => fake()->date(),
            'is_featured' => false,
            'project_url' => null,
            'repository_url' => 'https://github.com/Nouv-UI/' . Str::slug($name),
            'thumbnail' => null,
        ];
    }
}

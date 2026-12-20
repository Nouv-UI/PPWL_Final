<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Education;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ApiAndRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_and_master_api_endpoints_return_clean_json(): void
    {
        $category = Category::factory()->create(['name' => 'Website API', 'slug' => 'website-api']);
        $tech = Technology::factory()->create(['name' => 'Laravel API', 'slug' => 'laravel-api']);
        $project = Project::factory()->create([
            'category_id' => $category->id,
            'name' => 'API Portfolio Sample',
            'slug' => 'api-portfolio-sample',
            'status' => 'published',
        ]);
        $project->technologies()->attach($tech->id);

        $this->getJson('/api/projects?category=website-api')
            ->assertOk()
            ->assertJsonStructure(['data' => [['name', 'slug', 'summary', 'category', 'technologies']], 'links', 'meta'])
            ->assertJsonPath('data.0.slug', 'api-portfolio-sample')
            ->assertJsonMissingPath('data.0.id')
            ->assertJsonMissingPath('data.0.status');

        $this->getJson('/api/projects/' . $project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);

        $this->getJson('/api/projects/tidak-ada')->assertNotFound();

        $this->getJson('/api/categories')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'slug', 'projects_count']]]);

        $this->getJson('/api/technologies')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'slug', 'projects_count']]]);
    }

    public function test_contact_form_rate_limit_returns_429_on_fourth_request(): void
    {
        Queue::fake();

        $payload = [
            'name' => 'Tester Spam',
            'email' => 'spam@example.com',
            'message' => 'Pesan uji batas rate limit tiga kali per menit.',
        ];

        $this->post('/contact', $payload)->assertRedirect();
        $this->post('/contact', $payload)->assertRedirect();
        $this->post('/contact', $payload)->assertRedirect();
        $this->post('/contact', $payload)->assertStatus(429);
    }

    public function test_database_seeder_populates_complete_portfolio_dataset(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThanOrEqual(20, Project::count());
        $this->assertEquals(4, Category::count());
        $this->assertEquals(11, Technology::count());
        $this->assertEquals(8, Skill::count());
        $this->assertEquals(1, Education::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@example.com', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'user@example.com', 'role' => 'user']);
    }
}

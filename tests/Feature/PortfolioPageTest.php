<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_featured_projects_and_skills(): void
    {
        $featured = Project::factory()->create([
            'name' => 'Featured Showcase Project',
            'status' => 'published',
            'is_featured' => true,
        ]);
        $skill = Skill::factory()->create(['name' => 'Prototyping Uji']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($featured->name);
        $response->assertSee($skill->name);
    }

    public function test_projects_page_lists_published_and_hides_draft(): void
    {
        Project::factory()->create(['name' => 'Project Terbit Uji', 'status' => 'published']);
        Project::factory()->create(['name' => 'Project Draft Rahasia', 'status' => 'draft']);

        $response = $this->get('/projects');

        $response->assertOk();
        $response->assertSee('Project Terbit Uji');
        $response->assertDontSee('Project Draft Rahasia');
    }

    public function test_search_category_and_technology_filters_work(): void
    {
        $web = Category::factory()->create(['name' => 'Website Uji', 'slug' => 'website-uji']);
        $design = Category::factory()->create(['name' => 'Design Uji', 'slug' => 'design-uji']);
        $laravel = Technology::factory()->create(['name' => 'Laravel Uji', 'slug' => 'laravel-uji']);

        $match = Project::factory()->create([
            'category_id' => $web->id,
            'name' => 'Katalog Kopi Laravel',
            'status' => 'published',
        ]);
        $match->technologies()->attach($laravel->id);

        Project::factory()->create([
            'category_id' => $design->id,
            'name' => 'Poster Kopi Minimal',
            'status' => 'published',
        ]);

        $response = $this->get('/projects?search=Kopi&category=website-uji&technology=laravel-uji');

        $response->assertOk();
        $response->assertSee('Katalog Kopi Laravel');
        $response->assertDontSee('Poster Kopi Minimal');
    }

    public function test_project_detail_opens_by_slug_and_returns_404_for_unknown_or_draft(): void
    {
        $published = Project::factory()->create([
            'name' => 'Project Detail Uji',
            'slug' => 'project-detail-uji',
            'status' => 'published',
        ]);
        $draft = Project::factory()->create([
            'name' => 'Project Draft Uji',
            'slug' => 'project-draft-uji',
            'status' => 'draft',
        ]);

        $this->get('/projects/' . $published->slug)
            ->assertOk()
            ->assertSee('Project Detail Uji');

        $this->get('/projects/' . $draft->slug)->assertNotFound();
        $this->get('/projects/slug-yang-tidak-ada')->assertNotFound();
    }
}

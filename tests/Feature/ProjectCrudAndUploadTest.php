<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectCrudAndUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_project_with_thumbnail_and_technologies_and_pdf_is_rejected(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $tech = Technology::factory()->create(['name' => 'Laravel Test', 'slug' => 'laravel-test']);

        $pdf = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $this->actingAs($admin)->post('/post/projects', [
            'name' => 'Invalid PDF Project',
            'category_id' => $category->id,
            'description' => 'Deskripsi cukup panjang untuk pengujian validasi PDF.',
            'status' => 'published',
            'thumbnail' => $pdf,
        ])->assertSessionHasErrors('thumbnail');

        $image = UploadedFile::fake()->image('thumb.png', 800, 600);
        $response = $this->actingAs($admin)->post('/post/projects', [
            'name' => 'Project Upload Valid',
            'category_id' => $category->id,
            'short_description' => 'Ringkasan project upload.',
            'description' => 'Deskripsi lengkap project upload dengan thumbnail dan tech.',
            'role' => 'Full-Stack Developer',
            'status' => 'published',
            'project_date' => '2026-12-01',
            'repository_url' => 'https://github.com/Nouv-UI/test-repo',
            'technologies' => [$tech->id],
            'thumbnail' => $image,
        ]);

        $response->assertRedirect(route('post.projects.index'));
        $project = Project::where('name', 'Project Upload Valid')->firstOrFail();
        $this->assertNotNull($project->thumbnail);
        Storage::disk('public')->assertExists($project->thumbnail);
        $this->assertDatabaseHas('project_technology', [
            'project_id' => $project->id,
            'technology_id' => $tech->id,
        ]);
    }

    public function test_updating_thumbnail_deletes_old_file(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $oldImage = UploadedFile::fake()->image('old.png', 800, 600);
        $oldPath = $oldImage->store('projects/thumbnails', 'public');

        $project = Project::factory()->create([
            'category_id' => $category->id,
            'thumbnail' => $oldPath,
        ]);

        $newImage = UploadedFile::fake()->image('new.png', 800, 600);
        $this->actingAs($admin)->put("/post/projects/{$project->id}", [
            'name' => $project->name,
            'category_id' => $category->id,
            'description' => $project->description,
            'status' => 'published',
            'thumbnail' => $newImage,
        ])->assertRedirect(route('post.projects.index'));

        $project->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($project->thumbnail);
    }
}

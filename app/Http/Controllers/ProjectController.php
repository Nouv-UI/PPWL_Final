<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with(['category', 'technologies'])
            ->when($request->search, fn ($q, $s) => $q->search($s))
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('post.projects.index', compact('projects'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        return view('post.projects.create', compact('categories', 'technologies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:5|max:200|unique:projects,name',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'role' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        $validated['slug'] = $this->generateUniqueSlug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $project = Project::create($validated);
        $project->technologies()->sync($technologyIds);
        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        $project->load(['category', 'technologies', 'images']);

        return view('post.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();
        $project->load(['images', 'technologies']);

        return view('post.projects.edit', compact('project', 'categories', 'technologies'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:5|max:200|unique:projects,name,' . $project->id,
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:255',
            'description' => 'required|string|min:10',
            'role' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'is_featured' => 'nullable|boolean',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:min_width=400,min_height=300',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
        ]);

        if ($validated['name'] !== $project->name) {
            $validated['slug'] = $this->generateUniqueSlug($validated['name'], $project->id);
        }
        $validated['is_featured'] = $request->boolean('is_featured');
        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('projects/thumbnails', 'public');
        }

        $project->update($validated);
        $project->technologies()->sync($technologyIds);
        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.index')
            ->with('success', 'Project dipindahkan ke Trash.');
    }

    public function trash()
    {
        $projects = Project::onlyTrashed()->with('category')->latest('deleted_at')->get();

        return view('post.projects.trash', compact('projects'));
    }

    public function restore(string $id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();
        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.trash')
            ->with('success', 'Project berhasil dipulihkan.');
    }

    public function forceDelete(string $id)
    {
        $project = Project::onlyTrashed()->with('images')->findOrFail($id);

        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->forceDelete();
        Cache::forget('portfolio.featured');

        return redirect()->route('post.projects.trash')
            ->with('success', 'Project dihapus permanen.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 2;

        while (Project::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

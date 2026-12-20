<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('category')->latest()->paginate(10);

        return view('post.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('post.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:5|max:200',
            'description' => 'required|string|min:10',
        ]);

        Project::create($validated);

        return redirect()->route('post.projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        return view('post.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        return view('post.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:5|max:200',
            'description' => 'required|string|min:10',
        ]);

        $project->update($validated);

        return redirect()->route('post.projects.index')
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('post.projects.index')
            ->with('success', 'Project dipindahkan ke Trash.');
    }

    public function trash()
    {
        $projects = Project::onlyTrashed()->latest('deleted_at')->get();

        return view('post.projects.trash', compact('projects'));
    }

    public function restore(string $id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->restore();

        return redirect()->route('post.projects.trash')
            ->with('success', 'Project berhasil dipulihkan.');
    }

    public function forceDelete(string $id)
    {
        $project = Project::onlyTrashed()->findOrFail($id);
        $project->forceDelete();

        return redirect()->route('post.projects.trash')
            ->with('success', 'Project dihapus permanen.');
    }
}

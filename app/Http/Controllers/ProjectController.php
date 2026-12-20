<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->get();

        return view('post.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('post.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'description' => 'required|string',
        ]);

        Project::create($validated);

        return redirect()->route('post.projects.index');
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
            'name' => 'required|string|max:200',
            'description' => 'required|string',
        ]);

        $project->update($validated);

        return redirect()->route('post.projects.index');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('post.projects.index');
    }
}

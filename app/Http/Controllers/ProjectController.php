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

    public function show(string $id)
    {
        $project = Project::findOrFail($id);

        return view('post.projects.show', compact('project'));
    }
}

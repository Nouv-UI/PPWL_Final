<?php

namespace App\Http\Controllers;

use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TechnologyController extends Controller
{
    public function index()
    {
        $technologies = Technology::orderBy('name')->get();

        return view('post.technologies.index', compact('technologies'));
    }

    public function create()
    {
        return view('post.technologies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:technologies,name',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        Technology::create($validated);

        return redirect()->route('post.technologies.index')
            ->with('success', 'Technology berhasil ditambahkan.');
    }

    public function edit(Technology $technology)
    {
        return view('post.technologies.edit', compact('technology'));
    }

    public function update(Request $request, Technology $technology)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:technologies,name,' . $technology->id,
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $technology->update($validated);

        return redirect()->route('post.technologies.index')
            ->with('success', 'Technology berhasil diperbarui.');
    }

    public function destroy(Technology $technology)
    {
        $technology->delete();

        return redirect()->route('post.technologies.index')
            ->with('success', 'Technology berhasil dihapus.');
    }
}

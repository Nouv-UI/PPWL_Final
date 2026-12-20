<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('category')->orderBy('name')->get();

        return view('post.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('post.skills.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:skills,name',
            'category' => 'nullable|string|max:100',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
        ]);

        Skill::create($validated);
        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')
            ->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill)
    {
        return view('post.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:skills,name,' . $skill->id,
            'category' => 'nullable|string|max:100',
            'level' => 'required|in:Beginner,Intermediate,Advanced',
        ]);

        $skill->update($validated);
        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')
            ->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')
            ->with('success', 'Skill berhasil dihapus.');
    }
}

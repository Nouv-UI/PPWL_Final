<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('sort_order')->orderByDesc('id')->get();

        return view('post.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('post.educations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:150',
            'degree' => 'required|string|max:150',
            'period' => 'required|string|max:50',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        Education::create($validated);
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')
            ->with('success', 'Riwayat pendidikan berhasil ditambahkan.');
    }

    public function edit(Education $education)
    {
        return view('post.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $validated = $request->validate([
            'institution' => 'required|string|max:150',
            'degree' => 'required|string|max:150',
            'period' => 'required|string|max:50',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $education->update($validated);
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')
            ->with('success', 'Riwayat pendidikan berhasil diperbarui.');
    }

    public function destroy(Education $education)
    {
        $education->delete();
        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')
            ->with('success', 'Riwayat pendidikan berhasil dihapus.');
    }
}

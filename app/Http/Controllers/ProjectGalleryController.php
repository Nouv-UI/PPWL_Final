<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectGalleryController extends Controller
{
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'images' => 'required|array|max:10',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:min_width=800',
        ]);

        $existingCount = $project->images()->count();
        if ($existingCount + count($validated['images']) > 10) {
            return back()->withErrors([
                'images' => 'Maksimal 10 gambar galeri per project. Sisa slot: ' . max(0, 10 - $existingCount),
            ]);
        }

        $nextOrder = (int) $project->images()->max('sort_order') + 1;
        foreach ($request->file('images') as $file) {
            $project->images()->create([
                'image' => $file->store('projects/gallery', 'public'),
                'sort_order' => $nextOrder++,
            ]);
        }

        return back()->with('success', 'Gambar galeri berhasil ditambahkan.');
    }

    public function update(Request $request, Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        $validated = $request->validate([
            'caption' => 'nullable|string|max:255',
        ]);

        $image->update($validated);

        return back()->with('success', 'Caption gambar diperbarui.');
    }

    public function destroy(Project $project, ProjectImage $image)
    {
        abort_if($image->project_id !== $project->id, 404);

        Storage::disk('public')->delete($image->image);
        $image->delete();

        return back()->with('success', 'Gambar galeri dihapus.');
    }
}

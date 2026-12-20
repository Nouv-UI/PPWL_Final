<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function home()
    {
        $profile = Cache::remember('portfolio.profile', 3600, fn () => Profile::first());
        $featured = Cache::remember('portfolio.featured', 1800, fn () => Project::with(['category', 'technologies'])
            ->published()
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get());
        $skills = Cache::remember('portfolio.skills', 3600, fn () => Skill::orderBy('category')->orderBy('name')->get());

        return view('portfolio.home', compact('profile', 'featured', 'skills'));
    }

    public function about()
    {
        $profile = Cache::remember('portfolio.profile', 3600, fn () => Profile::first());
        $skills = Cache::remember('portfolio.skills', 3600, fn () => Skill::orderBy('category')->orderBy('name')->get());

        return view('portfolio.about', compact('profile', 'skills'));
    }

    public function education()
    {
        $educations = Cache::remember('portfolio.educations', 3600, fn () => Education::orderBy('sort_order')->orderByDesc('id')->get());

        return view('portfolio.education', compact('educations'));
    }

    public function projects(Request $request)
    {
        // Dynamic search/filter/sorting queries are intentionally NOT cached.
        $query = Project::with(['category', 'technologies'])
            ->published()
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")
                ->orWhere('short_description', 'like', "%{$s}%")
                ->orWhere('description', 'like', "%{$s}%")
                ->orWhere('role', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) => $q->whereHas(
                'category',
                fn ($w) => $w->where('slug', $c)
            ))
            ->when($request->technology, fn ($q, $t) => $q->whereHas(
                'technologies',
                fn ($w) => $w->where('slug', $t)
            ));

        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
                $query->orderBy('name');
                break;
            case 'tanggal':
                $query->orderByDesc('project_date')->latest();
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();
        $categories = Cache::remember('portfolio.categories', 3600, fn () => Category::orderBy('name')->get());
        $technologies = Cache::remember('portfolio.technologies', 3600, fn () => Technology::orderBy('name')->get());

        return view('portfolio.projects', compact('projects', 'categories', 'technologies'));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        $project->load(['category', 'technologies', 'images']);

        return view('portfolio.project-show', compact('project'));
    }
}

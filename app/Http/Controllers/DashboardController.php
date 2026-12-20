<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const CACHE_KEYS = [
        'portfolio.profile',
        'portfolio.featured',
        'portfolio.skills',
        'portfolio.categories',
        'portfolio.technologies',
        'portfolio.educations',
    ];

    public function index()
    {
        $cacheStatus = collect(self::CACHE_KEYS)->mapWithKeys(
            fn (string $key) => [$key => Cache::has($key)]
        );

        return view('post.dashboard', [
            'totalProjects' => Project::count(),
            'publishedProjects' => Project::where('status', 'published')->count(),
            'draftProjects' => Project::where('status', 'draft')->count(),
            'totalCategories' => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills' => Skill::count(),
            'totalMessages' => Contact::count(),
            'unreadMessages' => Contact::where('is_read', false)->count(),
            'latestProjects' => Project::with('category')->latest()->take(5)->get(),
            'categoriesWithCount' => Category::withCount('projects')->orderBy('name')->get(),
            'cacheStatus' => $cacheStatus,
            'pendingJobsCount' => DB::table('jobs')->count(),
            'failedJobsCount' => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache()
    {
        foreach (self::CACHE_KEYS as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Seluruh cache portfolio berhasil dibersihkan.');
    }
}

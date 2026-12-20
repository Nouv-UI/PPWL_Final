@extends('layouts.admin')

@section('title', 'Dashboard Admin - NouV')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Ringkasan data portfolio NouV.</p>
        </div>
        <a href="{{ route('post.projects.create') }}"
           class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
            + Tambah Project
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <x-stat-card label="Total Projects" :value="$totalProjects" color="text-gray-900" />
        <x-stat-card label="Published" :value="$publishedProjects" color="text-green-600" />
        <x-stat-card label="Draft" :value="$draftProjects" color="text-amber-600" />
        <x-stat-card label="Categories" :value="$totalCategories" color="text-indigo-600" />
        <x-stat-card label="Technologies" :value="$totalTechnologies" color="text-purple-600" />
        <x-stat-card label="Skills" :value="$totalSkills" color="text-blue-600" />
        <x-stat-card label="Total Pesan" :value="$totalMessages" color="text-slate-700" />
        <x-stat-card label="Pesan Belum Dibaca" :value="$unreadMessages" color="text-red-600" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Project Terbaru</h2>
                <a href="{{ route('post.projects.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Lihat semua</a>
            </div>
            <div class="divide-y divide-gray-200">
                @forelse ($latestProjects as $project)
                    <div class="py-3 flex items-center justify-between gap-4 text-sm">
                        <div>
                            <a href="{{ route('post.projects.edit', $project) }}" class="font-medium text-gray-900 hover:text-indigo-600">
                                {{ $project->name }}
                            </a>
                            <p class="text-xs text-gray-500">{{ $project->category?->name ?? 'Tanpa kategori' }}</p>
                        </div>
                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $project->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>
                @empty
                    <p class="text-sm text-gray-500 py-4">Belum ada project.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Project per Kategori</h2>
            <ul class="space-y-3 text-sm">
                @forelse ($categoriesWithCount as $category)
                    <li class="flex items-center justify-between">
                        <span class="text-gray-700">{{ $category->name }}</span>
                        <span class="rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-700">
                            {{ $category->projects_count }}
                        </span>
                    </li>
                @empty
                    <li class="text-gray-500">Belum ada kategori.</li>
                @endforelse
            </ul>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Cache Status</h2>
                <form action="{{ route('post.dashboard.cache-clear') }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-gray-900 text-white text-xs font-medium rounded-md hover:bg-gray-800">
                        Clear Cache
                    </button>
                </form>
            </div>
            <ul class="divide-y divide-gray-200 text-sm">
                @foreach ($cacheStatus as $key => $isCached)
                    <li class="py-2 flex items-center justify-between">
                        <code class="text-xs text-gray-700">{{ $key }}</code>
                        <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $isCached ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                            {{ $isCached ? 'Cached' : 'Empty' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Queue Monitor</h2>
            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-md border border-gray-200 p-4">
                    <p class="text-xs text-gray-500 uppercase">Pending Jobs</p>
                    <p class="mt-1 text-2xl font-bold text-indigo-600">{{ $pendingJobsCount }}</p>
                </div>
                <div class="rounded-md border border-gray-200 p-4">
                    <p class="text-xs text-gray-500 uppercase">Failed Jobs</p>
                    <p class="mt-1 text-2xl font-bold {{ $failedJobsCount > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $failedJobsCount }}</p>
                </div>
            </div>
            <p class="mt-4 text-xs text-gray-500">
                Driver aktif: <code>{{ config('queue.default') }}</code>. Jalankan <code>php artisan queue:work</code> untuk memproses antrean.
            </p>
        </div>
    </div>
@endsection

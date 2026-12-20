@extends('layouts.app')

@section('title', 'Projects - NouV Portfolio')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Projects</h1>
        <p class="mt-1 text-sm text-gray-600">Kumpulan proyek web, mobile, desain, dan eksplorasi lainnya.</p>
    </div>

    <form method="GET" action="{{ route('projects') }}" class="bg-white border border-gray-200 rounded-lg p-4 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, deskripsi, atau peran..."
                   class="md:col-span-2 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            <select name="category" class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <select name="sort" class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                <option value="az" @selected(request('sort') === 'az')>Judul A-Z</option>
            </select>
        </div>
        <div class="mt-3 flex items-center gap-3">
            <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                Terapkan Filter
            </button>
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($projects as $project)
            <article class="bg-white border border-gray-200 rounded-lg overflow-hidden flex flex-col">
                @if ($project->thumbnail)
                    <a href="{{ route('projects.show', $project) }}">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}"
                             class="w-full h-44 object-cover">
                    </a>
                @endif
                <div class="p-5 flex-1 flex flex-col">
                    <div class="flex items-center justify-between text-xs text-gray-500">
                        <span class="font-medium text-indigo-600">{{ $project->category?->name ?? 'Project' }}</span>
                        @if ($project->project_date)
                            <span>{{ $project->project_date->format('M Y') }}</span>
                        @endif
                    </div>
                    <h2 class="mt-1.5 text-base font-semibold text-gray-900">
                        <a href="{{ route('projects.show', $project) }}" class="hover:text-indigo-600">{{ $project->name }}</a>
                    </h2>
                    @if ($project->role)
                        <p class="mt-1 text-xs text-gray-500">Role: {{ $project->role }}</p>
                    @endif
                    <p class="mt-2 text-sm text-gray-600 flex-1">
                        {{ $project->short_description ?: \Illuminate\Support\Str::limit($project->description, 100) }}
                    </p>
                    @if ($project->technologies->isNotEmpty())
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($project->technologies as $tech)
                                <span class="rounded bg-gray-100 px-2 py-0.5 text-xs text-gray-700">{{ $tech->name }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white border border-gray-200 rounded-lg p-10 text-center text-sm text-gray-500">
                Tidak ada project yang cocok.
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $projects->links() }}
    </div>
@endsection

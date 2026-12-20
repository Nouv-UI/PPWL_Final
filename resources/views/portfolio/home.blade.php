@extends('layouts.app')

@section('title', 'Home - NouV Portfolio')

@section('content')
    <section class="bg-white border border-gray-200 rounded-lg p-8 mb-8">
        <p class="text-sm font-medium text-indigo-600">{{ $profile?->headline ?? 'Web Developer & UI Enthusiast' }}</p>
        <h1 class="mt-2 text-3xl font-bold text-gray-900">
            {{ $profile?->name ?? 'Muhammad Naufal Fitriarto' }} ({{ $profile?->display_name ?? 'NouV' }})
        </h1>
        <p class="mt-4 max-w-3xl text-gray-600 leading-relaxed">
            {{ $profile?->bio ?? 'Software Engineering Technology student at Sekolah Vokasi UGM focused on building web applications with a user-centered approach and close attention to craft, because every detail matters.' }}
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('projects') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                Lihat Semua Projects
            </a>
            <a href="{{ route('about') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                Tentang Saya
            </a>
        </div>
    </section>

    <section class="mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">Featured Projects</h2>
            <a href="{{ route('projects') }}" class="text-sm text-indigo-600 hover:text-indigo-800">Lihat semua &rarr;</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($featured as $project)
                <article class="bg-white border border-gray-200 rounded-lg overflow-hidden flex flex-col">
                    @if ($project->thumbnail)
                        <a href="{{ route('projects.show', $project) }}">
                            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}"
                                 class="w-full h-44 object-cover">
                        </a>
                    @endif
                    <div class="p-5 flex-1 flex flex-col">
                        <span class="text-xs font-medium text-indigo-600">{{ $project->category?->name ?? 'Project' }}</span>
                        <h3 class="mt-1 text-base font-semibold text-gray-900">
                            <a href="{{ route('projects.show', $project) }}" class="hover:text-indigo-600">{{ $project->name }}</a>
                        </h3>
                        <p class="mt-2 text-sm text-gray-600 flex-1">{{ $project->short_description ?: \Illuminate\Support\Str::limit($project->description, 100) }}</p>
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
                <p class="text-sm text-gray-500">Belum ada featured project.</p>
            @endforelse
        </div>
    </section>

    <section class="bg-white border border-gray-200 rounded-lg p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Skills</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($skills as $skill)
                <div class="rounded-md border border-gray-200 p-4">
                    <p class="font-medium text-gray-900">{{ $skill->name }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $skill->category }} &middot; {{ $skill->level }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada data skill.</p>
            @endforelse
        </div>
    </section>
@endsection

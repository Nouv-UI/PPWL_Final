@extends('layouts.app')

@section('title', $project->name . ' - NouV Portfolio')

@section('content')
    <div class="mb-4">
        <a href="{{ route('projects') }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Kembali ke Projects</a>
    </div>

    <article class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}"
                 class="w-full max-h-[420px] object-cover border-b border-gray-200">
        @endif

        <div class="p-8">
            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-500">
                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 font-medium text-indigo-700">
                    {{ $project->category?->name ?? 'Project' }}
                </span>
                @if ($project->role)
                    <span>Role: <strong class="text-gray-700">{{ $project->role }}</strong></span>
                @endif
                @if ($project->project_date)
                    <span>Tanggal: <strong class="text-gray-700">{{ $project->project_date->format('d M Y') }}</strong></span>
                @endif
            </div>

            <h1 class="mt-3 text-3xl font-bold text-gray-900">{{ $project->name }}</h1>

            @if ($project->short_description)
                <p class="mt-3 text-lg text-gray-600">{{ $project->short_description }}</p>
            @endif

            @if ($project->technologies->isNotEmpty())
                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach ($project->technologies as $tech)
                        <span class="rounded-md bg-gray-100 border border-gray-200 px-2.5 py-1 text-xs font-medium text-gray-700">
                            {{ $tech->name }}
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="mt-6 flex flex-wrap gap-3">
                @if ($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                        Lihat Repository GitHub
                    </a>
                @endif
                @if ($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer"
                       class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                        Live Demo
                    </a>
                @endif
            </div>

            <div class="mt-8 pt-6 border-t border-gray-200 text-gray-700 leading-relaxed whitespace-pre-line">
                {{ $project->description }}
            </div>

            @if ($project->images->isNotEmpty())
                <div class="mt-10 pt-6 border-t border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Galeri Project</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($project->images as $img)
                            <figure class="border border-gray-200 rounded-lg overflow-hidden">
                                <img src="{{ asset('storage/' . $img->image) }}" alt="{{ $img->caption ?: $project->name }}"
                                     class="w-full h-64 object-cover">
                                @if ($img->caption)
                                    <figcaption class="px-3 py-2 text-xs text-gray-600 bg-gray-50">{{ $img->caption }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </article>
@endsection

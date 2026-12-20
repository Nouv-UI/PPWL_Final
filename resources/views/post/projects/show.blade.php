@extends('layouts.admin')

@section('title', $project->name . ' - NouV')

@section('content')
    <div class="bg-white border border-gray-200 rounded-lg p-8">
        <a href="{{ route('post.projects.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Kembali ke daftar</a>
        <h1 class="mt-4 text-2xl font-bold text-gray-900">{{ $project->name }}</h1>
        <p class="mt-1 text-xs text-gray-500">
            {{ $project->category?->name ?? 'Tanpa kategori' }} &middot; {{ ucfirst($project->status) }} &middot; {{ $project->created_at?->format('d M Y H:i') }}
        </p>
        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}"
                 class="mt-6 max-h-80 rounded-lg border border-gray-200 object-cover">
        @endif
        <div class="mt-6 text-gray-700 leading-relaxed whitespace-pre-line">
            {{ $project->description }}
        </div>
        <div class="mt-8 flex items-center gap-3">
            <a href="{{ route('post.projects.edit', $project) }}"
               class="px-4 py-2 bg-amber-500 text-white text-sm font-medium rounded-md hover:bg-amber-600">
                Edit
            </a>
            <form action="{{ route('post.projects.destroy', $project) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">
                    Hapus
                </button>
            </form>
        </div>
    </div>
@endsection

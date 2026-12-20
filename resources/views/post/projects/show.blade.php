@extends('layouts.app')

@section('title', $project->name . ' - NouV')

@section('content')
    <div class="bg-white border border-gray-200 rounded-lg p-8">
        <a href="{{ route('post.projects.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Kembali ke daftar</a>
        <h1 class="mt-4 text-2xl font-bold text-gray-900">{{ $project->name }}</h1>
        <p class="mt-1 text-xs text-gray-500">Dibuat pada {{ $project->created_at?->format('d M Y H:i') }}</p>
        <div class="mt-6 text-gray-700 leading-relaxed whitespace-pre-line">
            {{ $project->description }}
        </div>
    </div>
@endsection

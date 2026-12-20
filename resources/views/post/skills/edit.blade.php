@extends('layouts.admin')

@section('title', 'Edit Skill - NouV Admin')

@section('content')
    <div class="max-w-lg bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-xl font-bold text-gray-900 mb-5">Edit Skill</h1>
        <form action="{{ route('post.skills.update', $skill) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Skill</label>
                <input type="text" name="name" id="name" value="{{ old('name', $skill->name) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="category" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                <input type="text" name="category" id="category" value="{{ old('category', $skill->category) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="level" class="block text-sm font-medium text-gray-700 mb-1">Level</label>
                <select name="level" id="level" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('level', $skill->level) === $lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
                @error('level') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">Simpan Perubahan</button>
                <a href="{{ route('post.skills.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
@endsection

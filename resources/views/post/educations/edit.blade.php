@extends('layouts.admin')

@section('title', 'Edit Education - NouV Admin')

@section('content')
    <div class="max-w-xl bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-xl font-bold text-gray-900 mb-5">Edit Education</h1>
        <form action="{{ route('post.educations.update', $education) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="institution" class="block text-sm font-medium text-gray-700 mb-1">Institusi</label>
                <input type="text" name="institution" id="institution" value="{{ old('institution', $education->institution) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                @error('institution') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="degree" class="block text-sm font-medium text-gray-700 mb-1">Program / Jurusan</label>
                <input type="text" name="degree" id="degree" value="{{ old('degree', $education->degree) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                @error('degree') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="period" class="block text-sm font-medium text-gray-700 mb-1">Periode</label>
                    <input type="text" name="period" id="period" value="{{ old('period', $education->period) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                    @error('period') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $education->sort_order) }}" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                </div>
            </div>
            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">{{ old('description', $education->description) }}</textarea>
            </div>
            <div class="flex items-center gap-3">
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">Simpan Perubahan</button>
                <a href="{{ route('post.educations.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
@endsection

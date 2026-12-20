@extends('layouts.admin')

@section('title', 'Tambah Project - NouV')

@section('content')
    <div class="max-w-3xl bg-white border border-gray-200 rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Tambah Project Baru</h1>

        <form action="{{ route('post.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Project</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">Ringkasan Singkat (maks 255 karakter)</label>
                <input type="text" name="short_description" id="short_description" value="{{ old('short_description') }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                @error('short_description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" id="category_id"
                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" id="status"
                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                        <option value="published" @selected(old('status', 'published') === 'published')>Published</option>
                        <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="project_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Project</label>
                    <input type="date" name="project_date" id="project_date" value="{{ old('project_date') }}"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('project_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role / Peran</label>
                    <input type="text" name="role" id="role" value="{{ old('role') }}" placeholder="e.g. Web Developer"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('role') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))
                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        Tampilkan di Featured Projects (Home)
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="repository_url" class="block text-sm font-medium text-gray-700 mb-1">Repository URL (GitHub)</label>
                    <input type="url" name="repository_url" id="repository_url" value="{{ old('repository_url') }}" placeholder="https://github.com/Nouv-UI/..."
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('repository_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="project_url" class="block text-sm font-medium text-gray-700 mb-1">Live Demo URL</label>
                    <input type="url" name="project_url" id="project_url" value="{{ old('project_url') }}" placeholder="https://..."
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('project_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <span class="block text-sm font-medium text-gray-700 mb-2">Technologies</span>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach ($technologies as $technology)
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="checkbox" name="technologies[]" value="{{ $technology->id }}"
                                   @checked(in_array($technology->id, old('technologies', [])))
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                            {{ $technology->name }}
                        </label>
                    @endforeach
                </div>
                @error('technologies') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label>
                <textarea name="description" id="description" rows="5"
                          class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Thumbnail (JPG/PNG/WebP, maks 2 MB, min 400x300 px)</label>
                <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                       class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium hover:file:bg-gray-200">
                @error('thumbnail') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                    Simpan
                </button>
                <a href="{{ route('post.projects.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>
@endsection

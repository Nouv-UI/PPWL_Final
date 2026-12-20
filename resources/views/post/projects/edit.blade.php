@extends('layouts.admin')

@section('title', 'Edit Project - NouV')

@section('content')
    <div class="max-w-3xl bg-white border border-gray-200 rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Project</h1>

        <form action="{{ route('post.projects.update', $project) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Project</label>
                <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}"
                       class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="short_description" class="block text-sm font-medium text-gray-700 mb-1">Ringkasan Singkat (maks 255 karakter)</label>
                <input type="text" name="short_description" id="short_description" value="{{ old('short_description', $project->short_description) }}"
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
                            <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>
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
                        <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
                        <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="project_date" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Project</label>
                    <input type="date" name="project_date" id="project_date" value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('project_date') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-1">Role / Peran</label>
                    <input type="text" name="role" id="role" value="{{ old('role', $project->role) }}"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('role') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-end pb-2">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))
                               class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                        Tampilkan di Featured Projects (Home)
                    </label>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="repository_url" class="block text-sm font-medium text-gray-700 mb-1">Repository URL (GitHub)</label>
                    <input type="url" name="repository_url" id="repository_url" value="{{ old('repository_url', $project->repository_url) }}"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('repository_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="project_url" class="block text-sm font-medium text-gray-700 mb-1">Live Demo URL</label>
                    <input type="url" name="project_url" id="project_url" value="{{ old('project_url', $project->project_url) }}"
                           class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    @error('project_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <span class="block text-sm font-medium text-gray-700 mb-2">Technologies</span>
                @php
                    $selectedTech = old('technologies', $project->technologies->pluck('id')->all());
                @endphp
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                    @foreach ($technologies as $technology)
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="checkbox" name="technologies[]" value="{{ $technology->id }}"
                                   @checked(in_array($technology->id, $selectedTech))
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
                          class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">{{ old('description', $project->description) }}</textarea>
                @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-medium text-gray-700 mb-1">Thumbnail Baru (kosongkan jika tidak diganti)</label>
                @if ($project->thumbnail)
                    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->name }}"
                         class="mb-3 h-32 w-48 rounded-md border border-gray-200 object-cover">
                @endif
                <input type="file" name="thumbnail" id="thumbnail" accept="image/*"
                       class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium hover:file:bg-gray-200">
                @error('thumbnail') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                    Simpan Perubahan
                </button>
                <a href="{{ route('post.projects.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Batal</a>
            </div>
        </form>
    </div>

    <div class="max-w-3xl mt-8 bg-white border border-gray-200 rounded-lg p-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold text-gray-900">Galeri Project ({{ $project->images->count() }}/10)</h2>
        </div>

        <form action="{{ route('post.projects.gallery.store', $project) }}" method="POST" enctype="multipart/form-data" class="mb-6 space-y-3">
            @csrf
            <div>
                <label for="images" class="block text-sm font-medium text-gray-700 mb-1">
                    Upload Gambar Galeri (bisa pilih banyak, maks 4 MB/file, min lebar 800 px)
                </label>
                <input type="file" name="images[]" id="images" multiple accept="image/*"
                       class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-gray-100 file:px-3 file:py-2 file:text-sm file:font-medium hover:file:bg-gray-200">
                @error('images') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                @error('images.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700">
                Upload ke Galeri
            </button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @forelse ($project->images as $image)
                <div class="border border-gray-200 rounded-md overflow-hidden">
                    <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?: $project->name }}"
                         class="h-40 w-full object-cover">
                    <div class="p-3 space-y-2">
                        <form action="{{ route('post.projects.gallery.update', [$project, $image]) }}" method="POST" class="flex gap-2">
                            @csrf
                            @method('PUT')
                            <input type="text" name="caption" value="{{ $image->caption }}" placeholder="Caption gambar..."
                                   class="flex-1 rounded-md border border-gray-300 px-2 py-1 text-xs">
                            <button type="submit" class="px-2.5 py-1 bg-gray-900 text-white text-xs rounded-md hover:bg-gray-800">
                                Simpan
                            </button>
                        </form>
                        <form action="{{ route('post.projects.gallery.destroy', [$project, $image]) }}" method="POST"
                              onsubmit="return confirm('Hapus gambar ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-red-600 hover:text-red-800">Hapus Gambar</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada gambar galeri.</p>
            @endforelse
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Technologies - NouV Admin')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Technologies</h1>
        <a href="{{ route('post.technologies.create') }}" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">+ Tambah Technology</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Nama</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Slug</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($technologies as $technology)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $technology->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $technology->slug }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('post.technologies.edit', $technology) }}" class="text-amber-600 hover:text-amber-800">Edit</a>
                            <form action="{{ route('post.technologies.destroy', $technology) }}" method="POST" class="inline" onsubmit="return confirm('Hapus technology ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada technology.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

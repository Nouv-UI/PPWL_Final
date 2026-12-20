@extends('layouts.app')

@section('title', 'Kelola Projects - NouV')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Daftar Projects</h1>
        <div class="flex items-center gap-3">
            <a href="{{ route('post.projects.trash') }}"
               class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                Trash
            </a>
            <a href="{{ route('post.projects.create') }}"
               class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                + Tambah Project
            </a>
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">No</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Nama Project</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Dibuat</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($projects as $project)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $project->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $project->created_at?->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('post.projects.show', $project) }}" class="text-indigo-600 hover:text-indigo-800">Detail</a>
                            <a href="{{ route('post.projects.edit', $project) }}" class="text-amber-600 hover:text-amber-800">Edit</a>
                            <form action="{{ route('post.projects.destroy', $project) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus project ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada data project.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

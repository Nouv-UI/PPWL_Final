@extends('layouts.admin')

@section('title', 'Trash Projects - NouV')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Trash Projects</h1>
            <p class="text-sm text-gray-500 mt-1">Data yang dihapus sementara (Soft Deletes).</p>
        </div>
        <a href="{{ route('post.projects.index') }}"
           class="px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
            &larr; Kembali ke Projects
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">No</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Nama Project</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Dihapus Pada</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($projects as $project)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $project->name }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $project->deleted_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <form action="{{ route('post.projects.restore', $project->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800 font-medium">Restore</button>
                            </form>
                            <form action="{{ route('post.projects.force-delete', $project->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Hapus permanen project ini? File terkait juga akan dihapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-gray-500">Trash kosong.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

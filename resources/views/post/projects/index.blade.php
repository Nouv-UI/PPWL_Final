@extends('layouts.admin')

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

    <form method="GET" action="{{ route('post.projects.index') }}" class="bg-white border border-gray-200 rounded-lg p-4 mb-5 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau deskripsi project..."
               class="flex-1 rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
        <select name="status" class="rounded-md border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            <option value="">Semua Status</option>
            <option value="published" @selected(request('status') === 'published')>Published</option>
            <option value="draft" @selected(request('status') === 'draft')>Draft</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">Filter</button>
        @if (request()->hasAny(['search', 'status']))
            <a href="{{ route('post.projects.index') }}" class="px-3 py-2 text-sm text-gray-600 hover:text-gray-900">Reset</a>
        @endif
    </form>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">No</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Nama Project</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Kategori</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Dibuat</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($projects as $project)
                    <tr>
                        <td class="px-4 py-3 text-gray-500">{{ ($projects->currentPage() - 1) * $projects->perPage() + $loop->iteration }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $project->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $project->category?->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $project->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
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
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada data project.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-sm text-gray-600">
        <div class="space-x-4">
            <span>Halaman : <strong>{{ $projects->currentPage() }}</strong></span>
            <span>Jumlah Data : <strong>{{ $projects->total() }}</strong></span>
            <span>Data Per Halaman : <strong>{{ $projects->perPage() }}</strong></span>
        </div>
        <div>
            {{ $projects->links() }}
        </div>
    </div>
@endsection

@extends('layouts.admin')

@section('title', 'Education - NouV Admin')

@section('content')
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Education</h1>
        <a href="{{ route('post.educations.create') }}" class="px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">+ Tambah Education</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Institusi</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Program / Jurusan</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Periode</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($educations as $education)
                    <tr>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $education->institution }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $education->degree }}</td>
                        <td class="px-4 py-3 text-gray-500">{{ $education->period }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('post.educations.edit', $education) }}" class="text-amber-600 hover:text-amber-800">Edit</a>
                            <form action="{{ route('post.educations.destroy', $education) }}" method="POST" class="inline" onsubmit="return confirm('Hapus riwayat pendidikan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Belum ada data pendidikan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

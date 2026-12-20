@extends('layouts.admin')

@section('title', 'Pesan Masuk - NouV Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pesan Masuk</h1>
        <p class="mt-1 text-sm text-gray-500">Daftar pesan yang dikirim melalui halaman Contact.</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Pengirim</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Subjek</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500">Waktu</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($contacts as $contact)
                    <tr class="{{ $contact->is_read ? '' : 'bg-indigo-50/40' }}">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $contact->name }}</p>
                            <p class="text-xs text-gray-500">{{ $contact->email }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-700">{{ $contact->subject ?: '(Tanpa subjek)' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium {{ $contact->is_read ? 'bg-gray-100 text-gray-600' : 'bg-amber-100 text-amber-700' }}">
                                {{ $contact->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-500">{{ $contact->created_at?->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3 text-right space-x-3">
                            <a href="{{ route('post.contacts.show', $contact) }}" class="text-indigo-600 hover:text-indigo-800">Baca</a>
                            <form action="{{ route('post.contacts.destroy', $contact) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pesan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $contacts->links() }}
    </div>
@endsection

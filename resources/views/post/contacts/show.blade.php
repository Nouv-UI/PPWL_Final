@extends('layouts.admin')

@section('title', 'Detail Pesan - NouV Admin')

@section('content')
    <div class="max-w-2xl bg-white border border-gray-200 rounded-lg p-8">
        <a href="{{ route('post.contacts.index') }}" class="text-sm text-indigo-600 hover:text-indigo-800">&larr; Kembali ke Pesan Masuk</a>

        <div class="mt-4 pb-4 border-b border-gray-200">
            <h1 class="text-xl font-bold text-gray-900">{{ $contact->subject ?: '(Tanpa subjek)' }}</h1>
            <p class="mt-1 text-sm text-gray-600">
                Dari: <strong>{{ $contact->name }}</strong> &lt;{{ $contact->email }}&gt;
            </p>
            <p class="mt-1 text-xs text-gray-500">{{ $contact->created_at?->format('d M Y H:i') }}</p>
        </div>

        <div class="mt-6 text-gray-800 leading-relaxed whitespace-pre-line">{{ $contact->message }}</div>

        <div class="mt-8 pt-4 border-t border-gray-200">
            <form action="{{ route('post.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700">
                    Hapus Pesan
                </button>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Education - NouV Portfolio')

@section('content')
    <section class="bg-white border border-gray-200 rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Education</h1>
        <div class="space-y-6">
            @forelse ($educations as $education)
                <div class="border-l-2 border-indigo-600 pl-5">
                    <p class="text-sm font-medium text-indigo-600">{{ $education->period }}</p>
                    <h2 class="mt-1 text-lg font-semibold text-gray-900">{{ $education->institution }}</h2>
                    <p class="text-sm font-medium text-gray-700">{{ $education->degree }}</p>
                    @if ($education->description)
                        <p class="mt-2 text-sm text-gray-600">{{ $education->description }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada riwayat pendidikan.</p>
            @endforelse
        </div>
    </section>
@endsection

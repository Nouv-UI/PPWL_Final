@extends('layouts.app')

@section('title', 'About - NouV Portfolio')

@section('content')
    <section class="bg-white border border-gray-200 rounded-lg p-8 mb-8">
        <h1 class="text-2xl font-bold text-gray-900">About Me</h1>
        <p class="mt-4 text-gray-600 leading-relaxed">
            {{ $profile?->bio ?? 'Software Engineering Technology student at Sekolah Vokasi UGM focused on building web applications with a user-centered approach and close attention to craft, because every detail matters.' }}
        </p>
        <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">Full Name</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $profile?->name ?? 'Muhammad Naufal Fitriarto' }} ({{ $profile?->display_name ?? 'NouV' }})</dd>
            </div>
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">NIM</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $profile?->nim ?? '25/567748/SV/27252' }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">Email</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $profile?->email ?? 'muhammadnaufalfitriarto@mail.ugm.ac.id' }}</dd>
            </div>
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">Links</dt>
                <dd class="mt-1 flex gap-4 font-medium text-indigo-600">
                    <a href="{{ $profile?->github_url ?? 'https://github.com/Nouv-UI' }}" target="_blank" rel="noopener noreferrer">GitHub</a>
                    <a href="{{ $profile?->linkedin_url ?? 'https://www.linkedin.com/in/naufalfitriarto/' }}" target="_blank" rel="noopener noreferrer">LinkedIn</a>
                </dd>
            </div>
        </dl>
    </section>

    <section class="bg-white border border-gray-200 rounded-lg p-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Skills</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse ($skills as $skill)
                <div class="rounded-md border border-gray-200 p-4">
                    <p class="font-medium text-gray-900">{{ $skill->name }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $skill->category }} &middot; {{ $skill->level }}</p>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum ada skill.</p>
            @endforelse
        </div>
    </section>
@endsection

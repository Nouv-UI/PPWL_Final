@extends('layouts.app')

@section('title', 'Home - NouV Portfolio')

@section('content')
    <section class="bg-white border border-gray-200 rounded-lg p-8">
        <p class="text-sm font-medium text-indigo-600">Web Developer &amp; UI Enthusiast</p>
        <h1 class="mt-2 text-3xl font-bold text-gray-900">Muhammad Naufal Fitriarto (NouV)</h1>
        <p class="mt-4 max-w-3xl text-gray-600 leading-relaxed">
            Software Engineering Technology student at Sekolah Vokasi UGM focused on building web applications with a
            user-centered approach and close attention to craft, because every detail matters.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('projects') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-md hover:bg-gray-800">
                Lihat Projects
            </a>
            <a href="{{ route('about') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-md hover:bg-gray-50">
                Tentang Saya
            </a>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        console.log('NouV portfolio loaded');
    </script>
@endpush

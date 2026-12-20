@extends('layouts.app')

@section('title', 'About - NouV Portfolio')

@section('content')
    <section class="bg-white border border-gray-200 rounded-lg p-8">
        <h1 class="text-2xl font-bold text-gray-900">About Me</h1>
        <p class="mt-4 text-gray-600 leading-relaxed">
            Software Engineering Technology student at Sekolah Vokasi UGM focused on building web applications with a
            user-centered approach and close attention to craft, because every detail matters.
        </p>
        <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">Full Name</dt>
                <dd class="mt-1 font-medium text-gray-900">Muhammad Naufal Fitriarto</dd>
            </div>
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">NIM</dt>
                <dd class="mt-1 font-medium text-gray-900">25/567748/SV/27252</dd>
            </div>
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">Email</dt>
                <dd class="mt-1 font-medium text-gray-900">muhammadnaufalfitriarto@mail.ugm.ac.id</dd>
            </div>
            <div class="rounded-md bg-gray-50 border border-gray-200 p-4">
                <dt class="text-gray-500">GitHub</dt>
                <dd class="mt-1 font-medium text-indigo-600"><a href="https://github.com/Nouv-UI" target="_blank" rel="noopener noreferrer">github.com/Nouv-UI</a></dd>
            </div>
        </dl>
    </section>
@endsection

@extends('layouts.admin')

@section('title', 'Profile Saya - NouV Admin')

@section('content')
    <div class="max-w-xl bg-white border border-gray-200 rounded-lg p-6">
        <h1 class="text-xl font-bold text-gray-900">Profile Saya</h1>
        <p class="mt-1 text-sm text-gray-500">Informasi akun yang sedang login.</p>

        <dl class="mt-6 space-y-4 text-sm">
            <div>
                <dt class="text-gray-500">Nama</dt>
                <dd class="font-medium text-gray-900">{{ Auth::user()->name }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Email</dt>
                <dd class="font-medium text-gray-900">{{ Auth::user()->email }}</dd>
            </div>
            <div>
                <dt class="text-gray-500">Role</dt>
                <dd>
                    <span class="inline-flex rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-medium text-indigo-700">
                        {{ strtoupper(Auth::user()->role) }}
                    </span>
                </dd>
            </div>
        </dl>

        <div class="mt-6 pt-4 border-t border-gray-200 flex gap-3 text-sm">
            <a href="{{ route('profile.edit') }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Edit Akun / Password</a>
            <a href="{{ route('post.projects.index') }}" class="text-gray-600 hover:text-gray-900">Kembali ke Projects</a>
        </div>
    </div>
@endsection

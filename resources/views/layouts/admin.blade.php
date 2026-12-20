<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - NouV Portfolio')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-100 text-gray-900 antialiased min-h-screen flex flex-col">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center gap-4">
                <div class="flex items-center gap-6 overflow-x-auto">
                    <a href="{{ route('post.dashboard.index') }}" class="text-base font-semibold text-gray-900 shrink-0">NouV Admin</a>
                    <div class="flex items-center gap-4 text-sm font-medium shrink-0">
                        <a href="{{ route('post.dashboard.index') }}"
                           class="{{ request()->routeIs('post.dashboard.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('post.projects.index') }}"
                           class="{{ request()->routeIs('post.projects.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Projects
                        </a>
                        <a href="{{ route('post.categories.index') }}"
                           class="{{ request()->routeIs('post.categories.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Categories
                        </a>
                        <a href="{{ route('post.technologies.index') }}"
                           class="{{ request()->routeIs('post.technologies.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Tech
                        </a>
                        <a href="{{ route('post.skills.index') }}"
                           class="{{ request()->routeIs('post.skills.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Skills
                        </a>
                        <a href="{{ route('post.educations.index') }}"
                           class="{{ request()->routeIs('post.educations.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Education
                        </a>
                        <a href="{{ route('post.contacts.index') }}"
                           class="{{ request()->routeIs('post.contacts.*') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Messages
                        </a>
                        <a href="{{ route('post.profile') }}"
                           class="{{ request()->routeIs('post.profile') ? 'text-indigo-600' : 'text-gray-600 hover:text-gray-900' }}">
                            Profile Saya
                        </a>
                        <a href="{{ route('home') }}" class="text-gray-600 hover:text-gray-900">Lihat Situs</a>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-sm shrink-0">
                    @auth
                        <span class="text-gray-600">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @include('partials.flash')
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>

<nav class="bg-white border-b border-gray-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-lg font-semibold text-gray-900 tracking-tight">
                    NouV
                </a>
                <div class="flex items-center gap-5 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="{{ request()->routeIs('home') ? 'text-indigo-600 border-b-2 border-indigo-600 py-5' : 'text-gray-600 hover:text-gray-900' }}">
                        Home
                    </a>
                    <a href="{{ route('about') }}"
                       class="{{ request()->routeIs('about') ? 'text-indigo-600 border-b-2 border-indigo-600 py-5' : 'text-gray-600 hover:text-gray-900' }}">
                        About
                    </a>
                    <a href="{{ route('education') }}"
                       class="{{ request()->routeIs('education') ? 'text-indigo-600 border-b-2 border-indigo-600 py-5' : 'text-gray-600 hover:text-gray-900' }}">
                        Education
                    </a>
                    <a href="{{ route('projects') }}"
                       class="{{ request()->routeIs('projects*') ? 'text-indigo-600 border-b-2 border-indigo-600 py-5' : 'text-gray-600 hover:text-gray-900' }}">
                        Projects
                    </a>
                    <a href="{{ route('contact') }}"
                       class="{{ request()->routeIs('contact*') ? 'text-indigo-600 border-b-2 border-indigo-600 py-5' : 'text-gray-600 hover:text-gray-900' }}">
                        Contact
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-4 text-sm">
                @auth
                    <span class="text-gray-600">{{ Auth::user()->name }}</span>
                    <a href="{{ route('post.dashboard.index') }}" class="font-medium text-indigo-600 hover:text-indigo-800">Admin</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-red-600">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<nav class="bg-gray-900 text-white shadow-sm">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="/" class="text-lg font-bold tracking-wide text-white transition-colors hover:text-gray-200">
            {{ config('app.name', 'Laravel') }}
        </a>

        <div class="flex flex-col gap-1 md:flex-row md:items-center md:gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('courses.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('students.*') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Students
                </a>
<a href="{{ route('students.create') }}"
   class="rounded-md px-3 py-2 text-sm font-medium transition">
    Create Student
</a>
                <form action="{{ route('logout') }}" method="POST" class="md:inline-flex">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-md px-3 py-2 text-left text-sm font-medium text-gray-300 transition-colors hover:bg-gray-700 hover:text-white md:w-auto md:text-left">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('register') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'bg-gray-800 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>

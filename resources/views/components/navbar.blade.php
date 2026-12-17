<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col md:flex-row items-center justify-between gap-4">

        <div class="text-2xl font-bold">
            Training Institute
        </div>

        <div class="flex flex-wrap items-center justify-center gap-4">

            @guest
                <a href="{{ route('register') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition">
                    Register
                </a>

                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition">
                    Login
                </a>
            @endguest

            @auth
                <a href="{{ route('courses.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                    Courses
                </a>

                <a href="{{ route('students.index') }}"
                   class="px-3 py-2 rounded-md hover:bg-gray-700 transition {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                    Students
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="px-3 py-2 rounded-md bg-red-600 hover:bg-red-700 transition">
                        Log Out
                    </button>
                </form>
            @endauth

        </div>
    </div>
</nav>

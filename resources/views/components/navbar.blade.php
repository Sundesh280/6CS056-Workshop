<nav class="bg-slate-900 text-white shadow-sm">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col gap-3 py-3 md:flex-row md:items-center md:justify-between md:h-16 md:py-0">
            <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-6">
                <a
                    href="{{ route('welcome') }}"
                    class="text-lg font-bold tracking-tight text-white hover:text-gray-200 transition"
                >
                    Training Institute
                </a>

                @auth
                    @php($navPrefix = auth()->user()->role === 'admin' ? 'admin.' : '')
                    <div class="flex flex-wrap items-center gap-2">
                        <a
                            href="{{ route($navPrefix . 'courses.index') }}"
                            class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('courses.*', 'admin.courses.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                        >
                            Courses
                        </a>
                        <a
                            href="{{ route($navPrefix . 'students.index') }}"
                            class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('students.*', 'admin.students.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                        >
                            Students
                        </a>
                    </div>
                @endauth
            </div>

            <div class="flex items-center gap-2">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="px-3 py-2 rounded-md text-sm font-medium text-slate-300 hover:bg-slate-800 hover:text-white transition cursor-pointer"
                        >
                            Log Out
                        </button>
                    </form>
                @endauth

                @guest
                    <a
                        href="{{ route('register') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('register') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Register
                    </a>
                    <a
                        href="{{ route('login') }}"
                        class="px-3 py-2 rounded-md text-sm font-medium transition {{ request()->routeIs('login') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                    >
                        Login
                    </a>
                @endguest
            </div>
        </div>
    </div>
</nav>

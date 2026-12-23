<nav class="bg-slate-900 text-white">
    <div class="mx-auto flex max-w-7xl flex-col items-center gap-3 px-4 py-4 sm:px-6 md:flex-row md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="shrink-0 text-xl font-bold tracking-tight hover:text-blue-200">
            Training <span class="text-blue-300">Institute</span>
        </a>

        <div class="flex min-w-0 flex-wrap items-center justify-center gap-1 md:flex-nowrap md:justify-end md:gap-2">
            @auth
                <a href="{{ route('students.index') }}"
                    class="inline-flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold whitespace-nowrap {{ request()->routeIs('students.*') ? 'bg-blue-700 text-white hover:bg-blue-800' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">Students</a>

                <a href="{{ route('courses.index') }}"
                    class="inline-flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold whitespace-nowrap {{ request()->routeIs('courses.*') ? 'bg-blue-700 text-white hover:bg-blue-800' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">Courses</a>

                <span class="order-last w-full text-center text-sm text-slate-300 wrap-anywhere md:order-none md:mx-2 md:w-auto md:border-l md:border-slate-700 md:pl-4">
                    Welcome {{ auth()->user()->name }}
                </span>

                <form action="{{ route('users.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold whitespace-nowrap cursor-pointer text-slate-200 hover:bg-slate-800 hover:text-white">Logout</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold whitespace-nowrap {{ request()->routeIs('login') ? 'bg-blue-700 text-white hover:bg-blue-800' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">Login</a>
                <a href="{{ route('users.register') }}" class="inline-flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold whitespace-nowrap {{ request()->routeIs('users.register') ? 'bg-blue-700 text-white hover:bg-blue-800' : 'text-slate-200 hover:bg-slate-800 hover:text-white' }}">Register</a>
            @endguest
        </div>
    </div>
</nav>

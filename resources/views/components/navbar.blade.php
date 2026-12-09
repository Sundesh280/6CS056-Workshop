<div class="navbar-inner">
    <a class="navbar-brand" href="{{ route('welcome') }}">Training Institute</a>

    @auth
        @php($navPrefix = auth()->user()->role === 'admin' ? 'admin.' : '')
        <a class="nav-link {{ request()->routeIs('courses.*', 'admin.courses.*') ? 'active' : '' }}" href="{{ route($navPrefix . 'courses.index') }}">Courses</a>
        <a class="nav-link {{ request()->routeIs('students.*', 'admin.students.*') ? 'active' : '' }}" href="{{ route($navPrefix . 'students.index') }}">Students</a>
        <form action="{{ route('logout') }}" method="POST" style="margin-left:auto">
            @csrf
            <button class="nav-link" type="submit">Log Out</button>
        </form>
    @endauth

    @guest
        <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}" style="margin-left:auto">Register</a>
        <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
    @endguest
</div>
